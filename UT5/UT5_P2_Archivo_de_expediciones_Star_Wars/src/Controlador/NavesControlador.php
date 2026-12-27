<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\NaveRepositorio;
use Override;

final class NavesControlador extends CatalogoControlador
{
    #[Override]
    protected function repositorio(): NaveRepositorio
    {
        return new NaveRepositorio($this->pdo());
    }

    #[Override]
    protected function seccion(): string
    {
        return 'naves';
    }

    #[Override]
    protected function clave(): string
    {
        return 'nave';
    }

    #[Override]
    protected function singular(): string
    {
        return 'nave';
    }

    #[Override]
    protected function mensajeEnUso(): string
    {
        return 'La nave no se puede borrar porque se utiliza en alguna expedición.';
    }
}
