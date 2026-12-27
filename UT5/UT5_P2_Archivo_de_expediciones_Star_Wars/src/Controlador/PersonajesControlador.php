<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\PersonajeRepositorio;
use Archivo\Soporte\Vista;
use Override;

final class PersonajesControlador extends CatalogoControlador
{
    #[Override]
    protected function repositorio(): PersonajeRepositorio
    {
        return new PersonajeRepositorio($this->pdo());
    }

    #[Override]
    protected function seccion(): string
    {
        return 'personajes';
    }

    #[Override]
    protected function clave(): string
    {
        return 'personaje';
    }

    #[Override]
    protected function singular(): string
    {
        return 'personaje';
    }

    #[Override]
    protected function mensajeEnUso(): string
    {
        return 'El personaje no se puede borrar porque participa en alguna expedición.';
    }

    #[Override]
    protected function mostrarListado(array $consulta): void
    {
        $nombre = $consulta['nombre'] ?? '';
        $nombre = is_string($nombre) && mb_check_encoding($nombre, 'UTF-8') ? trim($nombre) : '';

        Vista::mostrar('personajes/listado', [
            'titulo' => 'Personajes',
            'nombre' => $nombre,
            'personajes' => $nombre === ''
                ? $this->repositorio()->listar()
                : $this->repositorio()->buscarPorNombre($nombre),
        ]);
    }
}
