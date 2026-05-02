<?php
$pageTitle = 'Editar Cliente';
ob_start();
?>

<h2>Editar Cliente</h2>

<form action="index.php?action=clientes_update" method="POST">

    <input type="hidden" name="id" value="<?= $cliente['id_cliente'] ?>">

    <label>Nombre</label>
    <input type="text" name="nombre" value="<?= $cliente['nombre'] ?>">

    <label>Teléfono</label>
    <input type="text" name="telefono" value="<?= $cliente['telefono'] ?>">

    <label>Correo</label>
    <input type="email" name="correo" value="<?= $cliente['correo'] ?>">

    <button type="submit">Actualizar</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>