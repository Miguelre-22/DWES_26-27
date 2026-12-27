<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$seccion = 'expediciones';
require dirname(__DIR__) . '/cabecera.php';
?>
<?php if (Sesion::rol() === Sesion::GESTOR): ?>
    <p><a class="boton" href="/expediciones.php?accion=nueva">Alta de expedición</a></p>
<?php endif; ?>

<form class="filtros bloque-separado" action="/expediciones.php" method="get">
    <label>
        Planeta
        <select name="planeta_id">
            <option value="">Todos los planetas</option>
            <?php foreach ($datos['planetas'] as $planeta): ?>
                <option value="<?= h($planeta['id']) ?>" <?= $planeta['id'] === $datos['filtros']['planeta_id'] ? 'selected' : '' ?>>
                    <?= h($planeta['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Facción
        <select name="faccion_id">
            <option value="">Todas las facciones</option>
            <?php foreach ($datos['facciones'] as $faccion): ?>
                <option value="<?= h($faccion['id']) ?>" <?= $faccion['id'] === $datos['filtros']['faccion_id'] ? 'selected' : '' ?>>
                    <?= h($faccion['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <button type="submit">Filtrar</button>
</form>
<?php if ($datos['expediciones'] === []): ?>
    <p class="vacio">No hay expediciones que mostrar.</p>
<?php else: ?>
    <div class="tabla tabla-ancha">
        <table>
            <thead>
                <tr>
                    <th scope="col">Expedición</th>
                    <th scope="col">Salida</th>
                    <th scope="col">Base</th>
                    <th scope="col">Planeta</th>
                    <th scope="col">Facción</th>
                    <th scope="col">Nave</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($datos['expediciones'] as $expedicion): ?>
                    <tr>
                        <td><a href="/expediciones.php?id=<?= h($expedicion['id']) ?>"><?= h($expedicion['nombre']) ?></a></td>
                        <td><?= h($expedicion['fecha_salida']) ?></td>
                        <td><?= h($expedicion['base']) ?></td>
                        <td><?= h($expedicion['planeta']) ?></td>
                        <td><?= h($expedicion['faccion']) ?></td>
                        <td><?= h($expedicion['nave']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php require dirname(__DIR__) . '/pie.php'; ?>
