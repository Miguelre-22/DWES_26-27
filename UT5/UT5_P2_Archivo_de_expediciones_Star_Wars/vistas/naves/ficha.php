<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$seccion = 'naves';
$nave = $datos['nave'];
require dirname(__DIR__) . '/cabecera.php';
?>
<section class="panel">
    <dl class="ficha-datos">
        <div><dt>ID</dt><dd><?= h($nave['id']) ?></dd></div>
        <div><dt>Nombre</dt><dd><?= h($nave['nombre']) ?></dd></div>
    </dl>
</section>
<?php if (Sesion::rol() === Sesion::GESTOR): ?>
    <div class="acciones bloque-separado">
        <a class="boton" href="/naves.php?accion=editar&amp;id=<?= h($nave['id']) ?>">Editar</a>
        <form action="/naves.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($nave['id']) ?>">
            <button class="boton-peligro" type="submit">Borrar</button>
        </form>
    </div>
<?php endif; ?>
<?php require dirname(__DIR__) . '/pie.php'; ?>
