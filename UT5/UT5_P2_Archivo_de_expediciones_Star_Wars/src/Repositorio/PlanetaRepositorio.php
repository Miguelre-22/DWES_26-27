<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use Override;

final class PlanetaRepositorio extends CatalogoRepositorio
{
    #[Override]
    protected function tabla(): string
    {
        return 'planetas';
    }
}
