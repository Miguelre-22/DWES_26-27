<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$seccion = 'expediciones';
$expedicion = $datos['expedicion'];
require dirname(__DIR__) . '/cabecera.php';
?>
<section class="panel">
    <dl class="ficha-datos">
        <div><dt>ID</dt><dd><?= h($expedicion['id']) ?></dd></div>
        <div><dt>Nombre</dt><dd><?= h($expedicion['nombre']) ?></dd></div>
        <div><dt>Fecha de salida</dt><dd><?= h($expedicion['fecha_salida']) ?></dd></div>
        <div><dt>Base</dt><dd><?= h($expedicion['base']) ?></dd></div>
        <div><dt>Planeta</dt><dd><?= h($expedicion['planeta']) ?></dd></div>
        <div><dt>Facción</dt><dd><?= h($expedicion['faccion']) ?></dd></div>
        <div><dt>Nave</dt><dd><?= h($expedicion['nave']) ?></dd></div>
    </dl>
</section>

<section class="panel bloque-separado" aria-labelledby="titulo-tripulacion">
    <h2 id="titulo-tripulacion">Tripulación</h2>
    <ul class="lista-registros">
        <?php foreach ($datos['tripulacion'] as $tripulante): ?>
            <li>
                <a href="/personajes.php?id=<?= h($tripulante['personaje_id']) ?>"><?= h($tripulante['personaje']) ?></a>
                <span>· <?= h($tripulante['cometido']) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php if (Sesion::rol() === Sesion::GESTOR): ?>
    <div class="acciones bloque-separado">
        <a class="boton" href="/expediciones.php?accion=editar&amp;id=<?= h($expedicion['id']) ?>">Editar</a>
        <form action="/expediciones.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($expedicion['id']) ?>">
            <button class="boton-peligro" type="submit">Borrar</button>
        </form>
    </div>
<?php endif; ?>
<?php require dirname(__DIR__) . '/pie.php'; ?>
