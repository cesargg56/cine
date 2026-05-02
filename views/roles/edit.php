<?php
$pageTitle = 'Editar Rol';
ob_start();
?>

<h2>Editar Rol</h2>

<form action="index.php?action=roles_update" method="POST">

    <input type="hidden" name="id" value="<?= $rol['id_rol'] ?>">

    <label>Nombre</label>
    <input type="text" name="nombre" value="<?= $rol['nombre'] ?>">

    <button type="submit">Actualizar</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>