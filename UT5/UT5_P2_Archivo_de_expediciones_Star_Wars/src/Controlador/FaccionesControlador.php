<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\FaccionRepositorio;
use Override;

final class FaccionesControlador extends CatalogoControlador
{
    #[Override]
    protected function repositorio(): FaccionRepositorio
    {
        return new FaccionRepositorio($this->pdo());
    }

    #[Override]
    protected function seccion(): string
    {
        return 'facciones';
    }

    #[Override]
    protected function clave(): string
    {
        return 'faccion';
    }

    #[Override]
    protected function singular(): string
    {
        return 'facción';
    }

    #[Override]
    protected function mensajeEnUso(): string
    {
        return 'La facción no se puede borrar porque organiza alguna expedición.';
    }
}
