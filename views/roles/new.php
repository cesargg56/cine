<?php
$pageTitle = 'Nuevo Rol';
ob_start();
?>

<h2>Nuevo Rol</h2>

<form action="index.php?action=roles_create" method="POST">

    <label>Nombre</label>
    <input type="text" name="nombre" required>

    <button type="submit">Guardar</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>