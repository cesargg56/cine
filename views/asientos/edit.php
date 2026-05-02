<?php
$pageTitle = 'Editar Asiento';
ob_start();
?>

<h2>Editar Asiento</h2>

<form action="index.php?action=asientos_update" method="POST">

    <input type="hidden" name="id" value="<?= $asiento['id_asiento'] ?>">

    <label>Sala</label>
    <select name="id_sala">
        <?php foreach($salas as $s): ?>
            <option value="<?= $s['id_sala'] ?>"
                <?= $asiento['id_sala'] == $s['id_sala'] ? 'selected' : '' ?>>
                Sala <?= $s['numero_sala'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Número</label>
    <input type="text" name="numero" value="<?= $asiento['numero'] ?>">

    <button type="submit">Actualizar</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>