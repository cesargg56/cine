<?php
$pageTitle = 'Asientos';
ob_start();
?>

<div class="page-header">
    <h2>Asientos</h2>
    <a href="index.php?action=asientos_new" class="btn btn-primary">+ Nuevo Asiento</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Sala</th>
            <th>Número</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($asientos as $a): ?>
        <tr>
            <td><?= $a['id_asiento'] ?></td>
            <td><?= $a['numero_sala'] ?></td>
            <td><?= htmlspecialchars($a['numero']) ?></td>
            <td>
                <a href="index.php?action=asientos_edit&id=<?= $a['id_asiento'] ?>">Editar</a>
                <a href="index.php?action=asientos_delete&id=<?= $a['id_asiento'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>