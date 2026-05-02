<?php
$pageTitle = 'Nuevo Asiento';
ob_start();
?>

<h2>Nuevo Asiento</h2>

<form action="index.php?action=asientos_create" method="POST">

    <label>Sala</label>
    <select name="id_sala">
        <?php foreach($salas as $s): ?>
            <option value="<?= $s['id_sala'] ?>">
                Sala <?= $s['numero_sala'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Número de Asiento</label>
    <input type="text" name="numero" placeholder="Ej: A1, B2" required>

    <button type="submit">Guardar</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>
