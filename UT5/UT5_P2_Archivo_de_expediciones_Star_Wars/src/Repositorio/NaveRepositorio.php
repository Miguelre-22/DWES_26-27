<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use Override;

final class NaveRepositorio extends CatalogoRepositorio
{
    #[Override]
    protected function tabla(): string
    {
        return 'naves';
    }
}
