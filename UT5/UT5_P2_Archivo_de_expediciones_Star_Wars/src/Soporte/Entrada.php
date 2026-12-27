<?php

declare(strict_types=1);

namespace Archivo\Soporte;

final class Entrada
{
    // Valor máximo de una columna INTEGER en PostgreSQL.
    private const ID_MAXIMO = 2147483647;

    public static function id(mixed $valor): ?int
    {
        if (!is_string($valor) && !is_int($valor)) {
            return null;
        }

        $id = filter_var($valor, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => self::ID_MAXIMO],
        ]);

        return $id === false ? null : $id;
    }

    public static function texto(mixed $valor): ?string
    {
        // PostgreSQL rechaza el texto que no es UTF-8 y no admite el carácter nulo.
        if (!is_string($valor) || !mb_check_encoding($valor, 'UTF-8') || str_contains($valor, "\0")) {
            return null;
        }

        $texto = trim($valor);

        return $texto !== '' && mb_strlen($texto, 'UTF-8') <= 80 ? $texto : null;
    }

    public static function fecha(mixed $valor): ?string
    {
        if (!is_string($valor) || preg_match('/\A(\d{4})-(\d{2})-(\d{2})\z/', $valor, $partes) !== 1) {
            return null;
        }

        return checkdate((int) $partes[2], (int) $partes[3], (int) $partes[1]) ? $valor : null;
    }
}
