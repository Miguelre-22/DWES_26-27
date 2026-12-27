<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$seccion = 'planetas';
$planeta = $datos['planeta'];
require dirname(__DIR__) . '/cabecera.php';
?>
<section class="panel">
    <dl class="ficha-datos">
        <div><dt>ID</dt><dd><?= h($planeta['id']) ?></dd></div>
        <div><dt>Nombre</dt><dd><?= h($planeta['nombre']) ?></dd></div>
    </dl>
</section>

<section class="panel bloque-separado" aria-labelledby="titulo-bases">
    <h2 id="titulo-bases">Bases</h2>
    <?php if ($datos['bases'] === []): ?>
        <p>Este planeta no tiene bases registradas.</p>
    <?php else: ?>
        <ul class="lista-registros">
            <?php foreach ($datos['bases'] as $base): ?>
                <li><a href="/bases.php?id=<?= h($base['id']) ?>"><?= h($base['nombre']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?php if (Sesion::rol() === Sesion::GESTOR): ?>
    <div class="acciones bloque-separado">
        <a class="boton" href="/planetas.php?accion=editar&amp;id=<?= h($planeta['id']) ?>">Editar</a>
        <form action="/planetas.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($planeta['id']) ?>">
            <button class="boton-peligro" type="submit">Borrar</button>
        </form>
    </div>
<?php endif; ?>
<?php require dirname(__DIR__) . '/pie.php'; ?>
