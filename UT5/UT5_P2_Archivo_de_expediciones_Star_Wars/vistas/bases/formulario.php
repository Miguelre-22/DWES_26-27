<?php

use function Archivo\Soporte\h;

$seccion = 'bases';
// En el alta no hay id. Si se corrige un error, conserva los valores enviados.
$base = $datos['base'] ?? [];
require dirname(__DIR__) . '/cabecera.php';
?>
<?php if (isset($datos['error'])): ?>
    <p class="error" role="alert"><?= h($datos['error']) ?></p>
<?php endif; ?>
<form class="panel campos" action="/bases.php" method="post">
    <?php if (isset($base['id'])): ?>
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= h($base['id']) ?>">
    <?php else: ?>
        <input type="hidden" name="accion" value="crear">
    <?php endif; ?>
    <label>
        Nombre
        <input type="text" name="nombre" maxlength="80" value="<?= h($base['nombre'] ?? '') ?>" required>
    </label>
    <label>
        Planeta
        <select name="planeta_id" required>
            <option value="">Selecciona un planeta</option>
            <?php foreach ($datos['planetas'] as $planeta): ?>
                <option value="<?= h($planeta['id']) ?>" <?= (string) $planeta['id'] === (string) ($base['planeta_id'] ?? '') ? 'selected' : '' ?>>
                    <?= h($planeta['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <button type="submit">Guardar</button>
</form>
<?php require dirname(__DIR__) . '/pie.php'; ?>
