<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\BaseRepositorio;
use Archivo\Repositorio\PlanetaRepositorio;
use Override;

final class PlanetasControlador extends CatalogoControlador
{
    #[Override]
    protected function repositorio(): PlanetaRepositorio
    {
        return new PlanetaRepositorio($this->pdo());
    }

    #[Override]
    protected function seccion(): string
    {
        return 'planetas';
    }

    #[Override]
    protected function clave(): string
    {
        return 'planeta';
    }

    #[Override]
    protected function singular(): string
    {
        return 'planeta';
    }

    #[Override]
    protected function mensajeEnUso(): string
    {
        return 'El planeta no se puede borrar porque tiene bases asociadas.';
    }

    #[Override]
    protected function datosFicha(int $id): array
    {
        return ['bases' => (new BaseRepositorio($this->pdo()))->listarPorPlaneta($id)];
    }
}
