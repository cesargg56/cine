<?php
$pageTitle = 'Editar Sala';
ob_start();
?>

<h2>Editar Sala</h2>

<form action="index.php?action=salas_update" method="POST">

    <input type="hidden" name="id" value="<?= $sala['id_sala'] ?>">

    <label>Número de Sala</label>
    <input type="number" name="numero_sala" value="<?= $sala['numero_sala'] ?>">

    <label>Capacidad</label>
    <input type="number" name="capacidad" value="<?= $sala['capacidad'] ?>">

    <label>Tipo</label>
    <input type="text" name="tipo" value="<?= $sala['tipo'] ?>">

    <button type="submit">Actualizar</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>
