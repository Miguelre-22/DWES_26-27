<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$seccion = 'personajes';
$personaje = $datos['personaje'];
require dirname(__DIR__) . '/cabecera.php';
?>
<section class="panel">
    <dl class="ficha-datos">
        <div><dt>ID</dt><dd><?= h($personaje['id']) ?></dd></div>
        <div><dt>Nombre</dt><dd><?= h($personaje['nombre']) ?></dd></div>
    </dl>
</section>
<?php if (Sesion::rol() === Sesion::GESTOR): ?>
    <div class="acciones bloque-separado">
        <a class="boton" href="/personajes.php?accion=editar&amp;id=<?= h($personaje['id']) ?>">Editar</a>
        <form action="/personajes.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($personaje['id']) ?>">
            <button class="boton-peligro" type="submit">Borrar</button>
        </form>
    </div>
<?php endif; ?>
<?php require dirname(__DIR__) . '/pie.php'; ?>
