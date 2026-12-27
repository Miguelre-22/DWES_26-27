<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$seccion = 'planetas';
require dirname(__DIR__) . '/cabecera.php';
?>
<?php if (Sesion::rol() === Sesion::GESTOR): ?>
    <p><a class="boton" href="/planetas.php?accion=nueva">Alta de planeta</a></p>
<?php endif; ?>
<?php if ($datos['planetas'] === []): ?>
    <p class="vacio">No hay planetas registrados.</p>
<?php else: ?>
    <ul class="panel lista-registros">
        <?php foreach ($datos['planetas'] as $planeta): ?>
            <li>
                <a href="/planetas.php?id=<?= h($planeta['id']) ?>"><?= h($planeta['nombre']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php require dirname(__DIR__) . '/pie.php'; ?>
