<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use Override;

final class BaseRepositorio extends CatalogoRepositorio
{
    private const SELECCION =
        'SELECT b.id, b.nombre, b.planeta_id, p.nombre AS planeta
         FROM bases AS b
         JOIN planetas AS p ON p.id = b.planeta_id';

    #[Override]
    protected function tabla(): string
    {
        return 'bases';
    }

    #[Override]
    public function listar(): array
    {
        return $this->pdo->query(self::SELECCION . ' ORDER BY b.nombre, b.id')->fetchAll();
    }

    public function listarPorPlaneta(int $planetaId): array
    {
        $consulta = $this->pdo->prepare(
            'SELECT id, nombre FROM bases WHERE planeta_id = :planeta_id ORDER BY nombre, id'
        );
        $consulta->execute(['planeta_id' => $planetaId]);

        return $consulta->fetchAll();
    }

    #[Override]
    public function buscar(int $id): ?array
    {
        $consulta = $this->pdo->prepare(self::SELECCION . ' WHERE b.id = :id');
        $consulta->execute(['id' => $id]);

        return $consulta->fetch() ?: null;
    }

    #[Override]
    public function crear(array $datos): int
    {
        $consulta = $this->pdo->prepare(
            'INSERT INTO bases (nombre, planeta_id) VALUES (:nombre, :planeta_id) RETURNING id'
        );
        $consulta->execute(['nombre' => $datos['nombre'], 'planeta_id' => $datos['planeta_id']]);

        return (int) $consulta->fetchColumn();
    }

    #[Override]
    public function actualizar(int $id, array $datos): bool
    {
        $consulta = $this->pdo->prepare(
            'UPDATE bases SET nombre = :nombre, planeta_id = :planeta_id WHERE id = :id'
        );
        $consulta->execute([
            'nombre' => $datos['nombre'],
            'planeta_id' => $datos['planeta_id'],
            'id' => $id,
        ]);

        return $consulta->rowCount() === 1;
    }
}
