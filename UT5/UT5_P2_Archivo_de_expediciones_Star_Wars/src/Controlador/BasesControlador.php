<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\BaseRepositorio;
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Soporte\Entrada;
use Override;

final class BasesControlador extends CatalogoControlador
{
    #[Override]
    protected function repositorio(): BaseRepositorio
    {
        return new BaseRepositorio($this->pdo());
    }

    #[Override]
    protected function seccion(): string
    {
        return 'bases';
    }

    #[Override]
    protected function clave(): string
    {
        return 'base';
    }

    #[Override]
    protected function singular(): string
    {
        return 'base';
    }

    #[Override]
    protected function mensajeEnUso(): string
    {
        return 'La base no se puede borrar porque figura en alguna expedición.';
    }

    #[Override]
    protected function datosFormulario(): array
    {
        return ['planetas' => (new PlanetaRepositorio($this->pdo()))->listar()];
    }

    #[Override]
    protected function validar(array $post): array
    {
        [$datos, $error] = parent::validar($post);
        if ($error !== null) {
            return [null, $error];
        }

        $planetaId = Entrada::id($post['planeta_id'] ?? null);
        if ($planetaId === null || (new PlanetaRepositorio($this->pdo()))->buscar($planetaId) === null) {
            return [null, 'Selecciona un planeta del catálogo.'];
        }

        return [$datos + ['planeta_id' => $planetaId], null];
    }
}
