<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\BaseRepositorio;
use Archivo\Repositorio\ExpedicionRepositorio;
use Archivo\Repositorio\FaccionRepositorio;
use Archivo\Repositorio\NaveRepositorio;
use Archivo\Repositorio\PersonajeRepositorio;
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Servicio\ExpedicionServicio;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use Override;

final class ExpedicionesControlador extends CatalogoControlador
{
    #[Override]
    protected function repositorio(): ExpedicionRepositorio
    {
        return new ExpedicionRepositorio($this->pdo());
    }

    #[Override]
    protected function seccion(): string
    {
        return 'expediciones';
    }

    #[Override]
    protected function clave(): string
    {
        return 'expedicion';
    }

    #[Override]
    protected function singular(): string
    {
        return 'expedición';
    }

    #[Override]
    protected function mensajeEnUso(): string
    {
        return 'La expedición no se puede borrar porque tiene registros asociados.';
    }

    #[Override]
    protected function mostrarListado(array $consulta): void
    {
        $filtros = [];
        foreach (['planeta_id', 'faccion_id'] as $campo) {
            $valor = $consulta[$campo] ?? '';
            $filtros[$campo] = Entrada::id($valor);

            // La opción vacía del selector significa que no se aplica el filtro.
            if ($valor !== '' && $filtros[$campo] === null) {
                $this->errorIdentificador();
                return;
            }
        }

        Vista::mostrar('expediciones/listado', [
            'titulo' => 'Expediciones',
            'expediciones' => $this->repositorio()->listar($filtros['planeta_id'], $filtros['faccion_id']),
            'planetas' => (new PlanetaRepositorio($this->pdo()))->listar(),
            'facciones' => (new FaccionRepositorio($this->pdo()))->listar(),
            'filtros' => $filtros,
        ]);
    }

    #[Override]
    protected function datosFicha(int $id): array
    {
        return ['tripulacion' => $this->repositorio()->listarTripulacion($id)];
    }

    #[Override]
    protected function datosFormulario(): array
    {
        return [
            'bases' => (new BaseRepositorio($this->pdo()))->listar(),
            'facciones' => (new FaccionRepositorio($this->pdo()))->listar(),
            'naves' => (new NaveRepositorio($this->pdo()))->listar(),
            'personajes' => (new PersonajeRepositorio($this->pdo()))->listar(),
        ];
    }

    #[Override]
    protected function mostrarEdicion(mixed $valorId, ?string $error = null): void
    {
        $expedicion = $this->localizar($valorId);
        if ($expedicion !== null) {
            $participaciones = $this->repositorio()->listarTripulacion($expedicion['id']);
            $this->mostrarFormulario($expedicion, $participaciones, $error);
        }
    }

    #[Override]
    protected function crear(array $post): void
    {
        $this->guardar($post, null);
    }

    #[Override]
    protected function actualizar(array $post): void
    {
        $expedicion = $this->localizar($post['id'] ?? null);
        if ($expedicion !== null) {
            $this->guardar($post, $expedicion['id']);
        }
    }

    #[Override]
    protected function eliminar(int $id): bool
    {
        return (new ExpedicionServicio($this->pdo()))->borrar($id);
    }

    private function guardar(array $post, ?int $id): void
    {
        [$datos, $error] = $this->validar($post);
        if ($error !== null) {
            $this->mostrarFormularioEnviado($post, $id, $error);
            return;
        }

        $guardado = (new ExpedicionServicio($this->pdo()))->guardar($datos, $id);
        if ($guardado === null) {
            $this->errorNoEncontrado();
            return;
        }

        $this->confirmarGuardado($id === null ? 'Alta' : 'Edición', $guardado);
    }

    /** Vuelve al formulario con lo que escribió el gestor, también la tripulación. */
    private function mostrarFormularioEnviado(array $post, ?int $id, string $error): void
    {
        $campos = array_flip(['nombre', 'fecha_salida', 'base_id', 'faccion_id', 'nave_id']);
        $expedicion = array_filter(array_intersect_key($post, $campos), 'is_string');
        if ($id !== null) {
            $expedicion['id'] = $id;
        }

        $tripulacion = $post['tripulacion'] ?? [];
        $participaciones = is_array($tripulacion) ? array_filter($tripulacion, 'is_array') : [];
        $this->mostrarFormulario($expedicion, $participaciones, $error);
    }

    private function mostrarFormulario(array $expedicion, array $participaciones, ?string $error): void
    {
        Vista::mostrar('expediciones/formulario', [
            'titulo' => isset($expedicion['id']) ? 'Editar expedición' : 'Alta de expedición',
            'expedicion' => $expedicion,
            'participaciones' => $participaciones,
            'error' => $error,
        ] + $this->datosFormulario(), $error === null ? 200 : 422);
    }

    #[Override]
    protected function validar(array $post): array
    {
        [$datos, $error] = parent::validar($post);
        if ($error !== null) {
            return [null, $error];
        }

        $datos['fecha_salida'] = Entrada::fecha($post['fecha_salida'] ?? null);
        if ($datos['fecha_salida'] === null) {
            return [null, 'Indica una fecha de salida válida.'];
        }

        $referencias = [
            'base_id' => [new BaseRepositorio($this->pdo()), 'Selecciona una base del catálogo.'],
            'faccion_id' => [new FaccionRepositorio($this->pdo()), 'Selecciona una facción del catálogo.'],
            'nave_id' => [new NaveRepositorio($this->pdo()), 'Selecciona una nave del catálogo.'],
        ];
        foreach ($referencias as $campo => [$repositorio, $mensaje]) {
            $id = Entrada::id($post[$campo] ?? null);
            if ($id === null || $repositorio->buscar($id) === null) {
                return [null, $mensaje];
            }
            $datos[$campo] = $id;
        }

        [$participaciones, $error] = $this->validarTripulacion($post['tripulacion'] ?? null);

        return $error !== null
            ? [null, $error]
            : [$datos + ['participaciones' => $participaciones], null];
    }

    private function validarTripulacion(mixed $tripulacion): array
    {
        if (!is_array($tripulacion) || $tripulacion === []) {
            return [null, 'Añade al menos un tripulante.'];
        }

        $personajes = new PersonajeRepositorio($this->pdo());
        $participaciones = [];

        foreach ($tripulacion as $fila) {
            $personajeId = is_array($fila) ? Entrada::id($fila['personaje_id'] ?? null) : null;
            if ($personajeId === null || $personajes->buscar($personajeId) === null) {
                return [null, 'Selecciona un personaje del catálogo en cada fila de la tripulación.'];
            }

            // El ID del personaje es la clave del array, así se detectan los repetidos.
            if (isset($participaciones[$personajeId])) {
                return [null, 'Un personaje solo puede figurar una vez en la tripulación.'];
            }

            $cometido = Entrada::texto($fila['cometido'] ?? null);
            if ($cometido === null) {
                return [null, 'Escribe un cometido de 1 a 80 caracteres para cada tripulante.'];
            }

            $participaciones[$personajeId] = ['personaje_id' => $personajeId, 'cometido' => $cometido];
        }

        return [array_values($participaciones), null];
    }
}
