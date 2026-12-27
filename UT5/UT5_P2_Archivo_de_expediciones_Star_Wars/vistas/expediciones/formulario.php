<?php

use function Archivo\Soporte\h;

$seccion = 'expediciones';
// En el alta no hay id. Si se corrige un error, conserva los valores enviados.
$expedicion = $datos['expedicion'] ?? [];
// Variables que necesita el fragmento de la tripulación.
$personajes = $datos['personajes'];
$participaciones = $datos['participaciones'] ?? [];
require dirname(__DIR__) . '/cabecera.php';
?>
<?php if (isset($datos['error'])): ?>
    <p class="error" role="alert"><?= h($datos['error']) ?></p>
<?php endif; ?>
<form class="panel campos" action="/expediciones.php" method="post">
    <?php if (isset($expedicion['id'])): ?>
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= h($expedicion['id']) ?>">
    <?php else: ?>
        <input type="hidden" name="accion" value="crear">
    <?php endif; ?>
    <label>
        Nombre
        <input type="text" name="nombre" maxlength="80" value="<?= h($expedicion['nombre'] ?? '') ?>" required>
    </label>
    <div class="rejilla-formulario">
        <label>
            Fecha de salida
            <input type="date" name="fecha_salida" value="<?= h($expedicion['fecha_salida'] ?? '') ?>" required>
        </label>
        <label>
            Base
            <select name="base_id" required>
                <option value="">Selecciona una base</option>
                <?php foreach ($datos['bases'] as $base): ?>
                    <option value="<?= h($base['id']) ?>" <?= (string) $base['id'] === (string) ($expedicion['base_id'] ?? '') ? 'selected' : '' ?>>
                        <?= h($base['nombre']) ?> (<?= h($base['planeta']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Facción
            <select name="faccion_id" required>
                <option value="">Selecciona una facción</option>
                <?php foreach ($datos['facciones'] as $faccion): ?>
                    <option value="<?= h($faccion['id']) ?>" <?= (string) $faccion['id'] === (string) ($expedicion['faccion_id'] ?? '') ? 'selected' : '' ?>>
                        <?= h($faccion['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Nave
            <select name="nave_id" required>
                <option value="">Selecciona una nave</option>
                <?php foreach ($datos['naves'] as $nave): ?>
                    <option value="<?= h($nave['id']) ?>" <?= (string) $nave['id'] === (string) ($expedicion['nave_id'] ?? '') ? 'selected' : '' ?>>
                        <?= h($nave['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
    </div>
    <?php require dirname(__DIR__) . '/fragmentos/tripulacion.php'; ?>
    <button type="submit">Guardar</button>
</form>
<?php require dirname(__DIR__) . '/pie.php'; ?>
