<?php

declare(strict_types=1);

use Archivo\Infraestructura\FactoriaPDO;

// Carga antes config/arranque.php, que rellena $_ENV con el archivo .env.
return new FactoriaPDO([
    'host' => $_ENV['DB_HOST'],
    'puerto' => $_ENV['DB_PORT'],
    'base' => $_ENV['DB_NAME'],
    'usuario' => $_ENV['DB_USER'],
    'contrasena' => $_ENV['DB_PASSWORD'],
]);
