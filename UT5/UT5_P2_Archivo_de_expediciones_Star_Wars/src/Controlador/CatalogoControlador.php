<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Repositorio\CatalogoRepositorio;
use Archivo\Seguridad\Acceso;
use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use PDO;
use PDOException;

/** Recorrido común de las secciones: listado, ficha, alta, edición y borrado. */
abstract class CatalogoControlador
{
    private ?PDO $pdo = null;

    public function __construct(private readonly FactoriaPDO $factoria)
    {
    }

    abstract protected function repositorio(): CatalogoRepositorio;

    /** Clave de la sección: da nombre a su entrada en public, a su carpeta de vistas y al listado. */
    abstract protected function seccion(): string;

    /** Clave con la que las vistas leen un registro. */
    abstract protected function clave(): string;

    /** Nombre del tipo de registro en los textos. */
    abstract protected function singular(): string;

    abstract protected function mensajeEnUso(): string;

    final public function mostrar(string $metodo, array $consulta, array $post): void
    {
        if (!Acceso::consultar()) {
            return;
        }

        if ($metodo === 'POST') {
            $this->atenderPost($post);
            return;
        }

        if ($metodo !== 'GET') {
            header('Allow: GET, POST');
            Vista::error(405, 'La petición debe ser GET o POST.');
            return;
        }

        $this->atenderGet($consulta);
    }

    private function atenderGet(array $consulta): void
    {
        if (isset($consulta['accion'])) {
            if (!Acceso::gestionar()) {
                return;
            }

            match ($consulta['accion']) {
                'nueva' => $this->mostrarAlta(),
                'editar' => $this->mostrarEdicion($consulta['id'] ?? null),
                default => Vista::error(400, 'La acción solicitada no es válida.'),
            };
            return;
        }

        if (isset($consulta['id'])) {
            $this->mostrarFicha($consulta['id']);
            return;
        }

        $this->mostrarListado($consulta);
    }

    private function atenderPost(array $post): void
    {
        if (!Acceso::gestionar()) {
            return;
        }

        match ($post['accion'] ?? null) {
            'crear' => $this->crear($post),
            'editar' => $this->actualizar($post),
            'borrar' => $this->borrar($post['id'] ?? null),
            default => Vista::error(400, 'La acción solicitada no es válida.'),
        };
    }

    /** Abre la conexión la primera vez que hace falta y la comparte durante la petición. */
    protected function pdo(): PDO
    {
        return $this->pdo ??= $this->factoria->crear();
    }

    protected function ruta(): string
    {
        return '/' . $this->seccion() . '.php';
    }

    protected function mostrarListado(array $consulta): void
    {
        Vista::mostrar($this->seccion() . '/listado', [
            'titulo' => ucfirst($this->seccion()),
            $this->seccion() => $this->repositorio()->listar(),
        ]);
    }

    private function mostrarFicha(mixed $valorId): void
    {
        $registro = $this->localizar($valorId);
        if ($registro === null) {
            return;
        }

        Vista::mostrar($this->seccion() . '/ficha', [
            'titulo' => $registro['nombre'],
            $this->clave() => $registro,
        ] + $this->datosFicha($registro['id']));
    }

    /** $enviado permite conservar lo escrito cuando el alta contiene un error. */
    protected function mostrarAlta(?string $error = null, array $enviado = []): void
    {
        Vista::mostrar($this->seccion() . '/formulario', [
            'titulo' => 'Alta de ' . $this->singular(),
            $this->clave() => $enviado,
            'error' => $error,
        ] + $this->datosFormulario(), $error === null ? 200 : 422);
    }

    protected function mostrarEdicion(mixed $valorId, ?string $error = null): void
    {
        $registro = $this->localizar($valorId);
        if ($registro === null) {
            return;
        }

        Vista::mostrar($this->seccion() . '/formulario', [
            'titulo' => 'Editar ' . $this->singular(),
            $this->clave() => $registro,
            'error' => $error,
        ] + $this->datosFormulario(), $error === null ? 200 : 422);
    }

    protected function crear(array $post): void
    {
        [$datos, $error] = $this->validar($post);
        if ($error !== null) {
            // Conserva los campos de texto enviados. Sin id, el formulario sigue siendo de alta.
            $enviado = array_filter($post, 'is_string');
            unset($enviado['id']);
            $this->mostrarAlta($error, $enviado);
            return;
        }

        $this->confirmarGuardado('Alta', $this->repositorio()->crear($datos));
    }

    protected function actualizar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            $this->errorIdentificador();
            return;
        }

        [$datos, $error] = $this->validar($post);
        if ($error !== null) {
            // Muestra la fila guardada con el error, o un 404 si no existe.
            $this->mostrarEdicion($id, $error);
            return;
        }

        if (!$this->repositorio()->actualizar($id, $datos)) {
            $this->errorNoEncontrado();
            return;
        }

        $this->confirmarGuardado('Edición', $id);
    }

    private function borrar(mixed $valorId): void
    {
        $id = Entrada::id($valorId);
        if ($id === null) {
            $this->errorIdentificador();
            return;
        }

        try {
            $borrado = $this->eliminar($id);
        } catch (PDOException $error) {
            // 23503: otra fila referencia este registro.
            if ($error->getCode() !== '23503') {
                throw $error;
            }

            Vista::error(409, $this->mensajeEnUso());
            return;
        }

        if (!$borrado) {
            $this->errorNoEncontrado();
            return;
        }

        Sesion::avisar('Borrado de ' . $this->singular() . ': operación completada.');
        Vista::redirigir($this->ruta());
    }

    protected function eliminar(int $id): bool
    {
        return $this->repositorio()->borrar($id);
    }

    /** Devuelve [datos, null] si todo es correcto o [null, mensaje] si hay un error. */
    protected function validar(array $post): array
    {
        $nombre = Entrada::texto($post['nombre'] ?? null);

        return $nombre === null
            ? [null, 'Escribe un nombre de 1 a 80 caracteres.']
            : [['nombre' => $nombre], null];
    }

    /** Datos añadidos a la ficha, como las bases de un planeta. */
    protected function datosFicha(int $id): array
    {
        return [];
    }

    /** Datos añadidos al formulario, como las opciones de los selectores. */
    protected function datosFormulario(): array
    {
        return [];
    }

    /** Busca el registro. Si no puede devolverlo, muestra el error 400 o 404. */
    protected function localizar(mixed $valorId): ?array
    {
        $id = Entrada::id($valorId);
        if ($id === null) {
            $this->errorIdentificador();
            return null;
        }

        $registro = $this->repositorio()->buscar($id);
        if ($registro === null) {
            $this->errorNoEncontrado();
        }

        return $registro;
    }

    protected function confirmarGuardado(string $operacion, int $id): void
    {
        Sesion::avisar($operacion . ' de ' . $this->singular() . ': operación completada.');
        Vista::redirigir($this->ruta() . '?id=' . $id);
    }

    protected function errorIdentificador(): void
    {
        Vista::error(400, 'El identificador debe ser un entero positivo.');
    }

    protected function errorNoEncontrado(): void
    {
        Vista::error(404, 'No hay ningún registro con ese identificador.');
    }
}
