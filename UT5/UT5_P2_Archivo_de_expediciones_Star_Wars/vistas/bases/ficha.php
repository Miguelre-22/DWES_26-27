<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$seccion = 'bases';
$base = $datos['base'];
require dirname(__DIR__) . '/cabecera.php';
?>
<section class="panel">
    <dl class="ficha-datos">
        <div><dt>ID</dt><dd><?= h($base['id']) ?></dd></div>
        <div><dt>Nombre</dt><dd><?= h($base['nombre']) ?></dd></div>
        <div><dt>Planeta</dt><dd><?= h($base['planeta']) ?></dd></div>
    </dl>
</section>
<?php if (Sesion::rol() === Sesion::GESTOR): ?>
    <div class="acciones bloque-separado">
        <a class="boton" href="/bases.php?accion=editar&amp;id=<?= h($base['id']) ?>">Editar</a>
        <form action="/bases.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($base['id']) ?>">
            <button class="boton-peligro" type="submit">Borrar</button>
        </form>
    </div>
<?php endif; ?>
<?php require dirname(__DIR__) . '/pie.php'; ?>
