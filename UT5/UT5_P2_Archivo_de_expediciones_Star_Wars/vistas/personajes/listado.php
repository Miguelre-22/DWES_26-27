<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$seccion = 'personajes';
require dirname(__DIR__) . '/cabecera.php';
?>
<?php if (Sesion::rol() === Sesion::GESTOR): ?>
    <p><a class="boton" href="/personajes.php?accion=nueva">Alta de personaje</a></p>
<?php endif; ?>

<form class="filtros bloque-separado" action="/personajes.php" method="get">
    <label>
        Nombre
        <input type="search" name="nombre" value="<?= h($datos['nombre']) ?>">
    </label>
    <button type="submit">Buscar</button>
</form>
<?php if ($datos['personajes'] === []): ?>
    <p class="vacio"><?= $datos['nombre'] === '' ? 'No hay personajes registrados.' : 'Ningún personaje coincide con la búsqueda.' ?></p>
<?php else: ?>
    <ul class="panel lista-registros">
        <?php foreach ($datos['personajes'] as $personaje): ?>
            <li>
                <a href="/personajes.php?id=<?= h($personaje['id']) ?>"><?= h($personaje['nombre']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php require dirname(__DIR__) . '/pie.php'; ?>
