<?php
$pageTitle = 'Nuevo Cliente';
ob_start();
?>

<h2>Nuevo Cliente</h2>

<form action="index.php?action=clientes_create" method="POST">

    <label>Nombre</label>
    <input type="text" name="nombre" required>

    <label>Teléfono</label>
    <input type="text" name="telefono">

    <label>Correo</label>
    <input type="email" name="correo">

    <button type="submit">Guardar</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>