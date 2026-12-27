<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use Override;

final class PersonajeRepositorio extends CatalogoRepositorio
{
    #[Override]
    protected function tabla(): string
    {
        return 'personajes';
    }

    public function buscarPorNombre(string $texto): array
    {
        $consulta = $this->pdo->prepare(
            'SELECT id, nombre FROM personajes WHERE nombre ILIKE :patron ORDER BY nombre, id'
        );
        // Si el usuario escribe % o _, se buscan como caracteres normales y no como comodines.
        $consulta->execute(['patron' => '%' . addcslashes($texto, '\\%_') . '%']);

        return $consulta->fetchAll();
    }
}
