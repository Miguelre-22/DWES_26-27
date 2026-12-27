<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$seccion = 'facciones';
require dirname(__DIR__) . '/cabecera.php';
?>
<?php if (Sesion::rol() === Sesion::GESTOR): ?>
    <p><a class="boton" href="/facciones.php?accion=nueva">Alta de facción</a></p>
<?php endif; ?>
<?php if ($datos['facciones'] === []): ?>
    <p class="vacio">No hay facciones registradas.</p>
<?php else: ?>
    <ul class="panel lista-registros">
        <?php foreach ($datos['facciones'] as $faccion): ?>
            <li>
                <a href="/facciones.php?id=<?= h($faccion['id']) ?>"><?= h($faccion['nombre']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php require dirname(__DIR__) . '/pie.php'; ?>
