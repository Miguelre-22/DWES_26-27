<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$seccion = 'naves';
require dirname(__DIR__) . '/cabecera.php';
?>
<?php if (Sesion::rol() === Sesion::GESTOR): ?>
    <p><a class="boton" href="/naves.php?accion=nueva">Alta de nave</a></p>
<?php endif; ?>
<?php if ($datos['naves'] === []): ?>
    <p class="vacio">No hay naves registradas.</p>
<?php else: ?>
    <ul class="panel lista-registros">
        <?php foreach ($datos['naves'] as $nave): ?>
            <li>
                <a href="/naves.php?id=<?= h($nave['id']) ?>"><?= h($nave['nombre']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php require dirname(__DIR__) . '/pie.php'; ?>
