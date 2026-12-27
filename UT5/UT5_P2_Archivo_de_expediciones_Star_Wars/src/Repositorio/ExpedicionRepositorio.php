<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use Override;

final class ExpedicionRepositorio extends CatalogoRepositorio
{
    private const SELECCION =
        'SELECT e.id, e.nombre, e.fecha_salida, e.base_id, e.faccion_id, e.nave_id,
                b.nombre AS base, p.nombre AS planeta, f.nombre AS faccion, n.nombre AS nave
         FROM expediciones AS e
         JOIN bases AS b ON b.id = e.base_id
         JOIN planetas AS p ON p.id = b.planeta_id
         JOIN facciones AS f ON f.id = e.faccion_id
         JOIN naves AS n ON n.id = e.nave_id';

    #[Override]
    protected function tabla(): string
    {
        return 'expediciones';
    }

    /** Cada filtro que llega con valor añade una condición. Si llegan los dos, se aplican ambos. */
    #[Override]
    public function listar(?int $planetaId = null, ?int $faccionId = null): array
    {
        $condiciones = [];
        $parametros = [];

        if ($planetaId !== null) {
            $condiciones[] = 'b.planeta_id = :planeta_id';
            $parametros['planeta_id'] = $planetaId;
        }

        if ($faccionId !== null) {
            $condiciones[] = 'e.faccion_id = :faccion_id';
            $parametros['faccion_id'] = $faccionId;
        }

        $donde = $condiciones === [] ? '' : ' WHERE ' . implode(' AND ', $condiciones);
        $consulta = $this->pdo->prepare(self::SELECCION . $donde . ' ORDER BY e.fecha_salida, e.id');
        $consulta->execute($parametros);

        return $consulta->fetchAll();
    }

    #[Override]
    public function buscar(int $id): ?array
    {
        $consulta = $this->pdo->prepare(self::SELECCION . ' WHERE e.id = :id');
        $consulta->execute(['id' => $id]);

        return $consulta->fetch() ?: null;
    }

    public function listarTripulacion(int $expedicionId): array
    {
        $consulta = $this->pdo->prepare(
            'SELECT pa.personaje_id, pe.nombre AS personaje, pa.cometido
             FROM participaciones AS pa
             JOIN personajes AS pe ON pe.id = pa.personaje_id
             WHERE pa.expedicion_id = :expedicion_id
             ORDER BY pe.nombre, pe.id'
        );
        $consulta->execute(['expedicion_id' => $expedicionId]);

        return $consulta->fetchAll();
    }

    #[Override]
    public function crear(array $datos): int
    {
        $consulta = $this->pdo->prepare(
            'INSERT INTO expediciones (nombre, fecha_salida, base_id, faccion_id, nave_id)
             VALUES (:nombre, :fecha_salida, :base_id, :faccion_id, :nave_id)
             RETURNING id'
        );
        $consulta->execute($this->columnas($datos));

        return (int) $consulta->fetchColumn();
    }

    #[Override]
    public function actualizar(int $id, array $datos): bool
    {
        $consulta = $this->pdo->prepare(
            'UPDATE expediciones
             SET nombre = :nombre, fecha_salida = :fecha_salida, base_id = :base_id,
                 faccion_id = :faccion_id, nave_id = :nave_id
             WHERE id = :id'
        );
        $consulta->execute($this->columnas($datos) + ['id' => $id]);

        return $consulta->rowCount() === 1;
    }

    public function insertarParticipaciones(int $expedicionId, array $participaciones): void
    {
        $consulta = $this->pdo->prepare(
            'INSERT INTO participaciones (expedicion_id, personaje_id, cometido)
             VALUES (:expedicion_id, :personaje_id, :cometido)'
        );

        foreach ($participaciones as $participacion) {
            $consulta->execute([
                'expedicion_id' => $expedicionId,
                'personaje_id' => $participacion['personaje_id'],
                'cometido' => $participacion['cometido'],
            ]);
        }
    }

    public function borrarParticipaciones(int $expedicionId): void
    {
        $consulta = $this->pdo->prepare('DELETE FROM participaciones WHERE expedicion_id = :expedicion_id');
        $consulta->execute(['expedicion_id' => $expedicionId]);
    }

    /** Separa las columnas de la tabla del resto de datos, como las participaciones. */
    private function columnas(array $datos): array
    {
        return [
            'nombre' => $datos['nombre'],
            'fecha_salida' => $datos['fecha_salida'],
            'base_id' => $datos['base_id'],
            'faccion_id' => $datos['faccion_id'],
            'nave_id' => $datos['nave_id'],
        ];
    }
}
