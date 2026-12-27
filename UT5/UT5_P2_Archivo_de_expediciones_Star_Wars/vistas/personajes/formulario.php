<?php

use function Archivo\Soporte\h;

$seccion = 'personajes';
// En el alta no hay id. Si se corrige un error, conserva los valores enviados.
$personaje = $datos['personaje'] ?? [];
require dirname(__DIR__) . '/cabecera.php';
?>
<?php if (isset($datos['error'])): ?>
    <p class="error" role="alert"><?= h($datos['error']) ?></p>
<?php endif; ?>
<form class="panel campos" action="/personajes.php" method="post">
    <?php if (isset($personaje['id'])): ?>
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= h($personaje['id']) ?>">
    <?php else: ?>
        <input type="hidden" name="accion" value="crear">
    <?php endif; ?>
    <label>
        Nombre
        <input type="text" name="nombre" maxlength="80" value="<?= h($personaje['nombre'] ?? '') ?>" required>
    </label>
    <button type="submit">Guardar</button>
</form>
<?php require dirname(__DIR__) . '/pie.php'; ?>
