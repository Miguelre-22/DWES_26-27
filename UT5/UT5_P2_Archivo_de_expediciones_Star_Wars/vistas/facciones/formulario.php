<?php

use function Archivo\Soporte\h;

$seccion = 'facciones';
// En el alta no hay id. Si se corrige un error, conserva los valores enviados.
$faccion = $datos['faccion'] ?? [];
require dirname(__DIR__) . '/cabecera.php';
?>
<?php if (isset($datos['error'])): ?>
    <p class="error" role="alert"><?= h($datos['error']) ?></p>
<?php endif; ?>
<form class="panel campos" action="/facciones.php" method="post">
    <?php if (isset($faccion['id'])): ?>
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= h($faccion['id']) ?>">
    <?php else: ?>
        <input type="hidden" name="accion" value="crear">
    <?php endif; ?>
    <label>
        Nombre
        <input type="text" name="nombre" maxlength="80" value="<?= h($faccion['nombre'] ?? '') ?>" required>
    </label>
    <button type="submit">Guardar</button>
</form>
<?php require dirname(__DIR__) . '/pie.php'; ?>
