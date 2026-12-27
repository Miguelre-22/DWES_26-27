<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use PDO;

/** Operaciones comunes a las tablas que tienen id y nombre. */
abstract class CatalogoRepositorio
{
    public function __construct(protected readonly PDO $pdo)
    {
    }

    /** Nombre fijo de la tabla. Nunca procede de la petición. */
    abstract protected function tabla(): string;

    public function listar(): array
    {
        return $this->pdo->query("SELECT id, nombre FROM {$this->tabla()} ORDER BY nombre, id")->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $consulta = $this->pdo->prepare("SELECT id, nombre FROM {$this->tabla()} WHERE id = :id");
        $consulta->execute(['id' => $id]);

        return $consulta->fetch() ?: null;
    }

    public function crear(array $datos): int
    {
        $consulta = $this->pdo->prepare("INSERT INTO {$this->tabla()} (nombre) VALUES (:nombre) RETURNING id");
        $consulta->execute(['nombre' => $datos['nombre']]);

        return (int) $consulta->fetchColumn();
    }

    public function actualizar(int $id, array $datos): bool
    {
        $consulta = $this->pdo->prepare("UPDATE {$this->tabla()} SET nombre = :nombre WHERE id = :id");
        $consulta->execute(['nombre' => $datos['nombre'], 'id' => $id]);

        return $consulta->rowCount() === 1;
    }

    public function borrar(int $id): bool
    {
        $consulta = $this->pdo->prepare("DELETE FROM {$this->tabla()} WHERE id = :id");
        $consulta->execute(['id' => $id]);

        return $consulta->rowCount() === 1;
    }
}
