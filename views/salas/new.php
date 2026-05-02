<?php
$pageTitle = 'Nueva Sala';
ob_start();
?>

<h2>Nueva Sala</h2>

<form action="index.php?action=salas_create" method="POST">

    <label>Número de Sala</label>
    <input type="number" name="numero_sala" required>

    <label>Capacidad</label>
    <input type="number" name="capacidad" required>

    <label>Tipo</label>
    <input type="text" name="tipo" placeholder="2D, 3D, IMAX">

    <button type="submit">Guardar</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>