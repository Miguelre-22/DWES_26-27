<?php

declare(strict_types=1);

namespace Archivo\Servicio;

use Archivo\Repositorio\ExpedicionRepositorio;
use PDO;
use Throwable;

/** Mantiene sincronizadas cada expedición y su tripulación. */
final class ExpedicionServicio
{
    private readonly ExpedicionRepositorio $expediciones;

    public function __construct(private readonly PDO $pdo)
    {
        // El repositorio comparte el PDO para que sus escrituras entren en la transacción.
        $this->expediciones = new ExpedicionRepositorio($pdo);
    }

    /**
     * Da de alta la expedición si $id es null y la edita en otro caso.
     * Devuelve el ID guardado, o null si la expedición que se edita no existe.
     */
    public function guardar(array $datos, ?int $id): ?int
    {
        return $this->enTransaccion(function () use ($datos, $id): ?int {
            if ($id === null) {
                $id = $this->expediciones->crear($datos);
            } elseif ($this->expediciones->actualizar($id, $datos)) {
                $this->expediciones->borrarParticipaciones($id);
            } else {
                return null;
            }

            $this->expediciones->insertarParticipaciones($id, $datos['participaciones']);

            return $id;
        });
    }

    public function borrar(int $id): bool
    {
        return $this->enTransaccion(function () use ($id): bool {
            $this->expediciones->borrarParticipaciones($id);

            return $this->expediciones->borrar($id);
        });
    }

    /** Confirma si la operación termina. Si algo falla, revierte y propaga el error. */
    private function enTransaccion(callable $operacion): mixed
    {
        $this->pdo->beginTransaction();

        try {
            $resultado = $operacion();
            $this->pdo->commit();

            return $resultado;
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $error;
        }
    }
}
