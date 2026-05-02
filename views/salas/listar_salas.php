<?php
$pageTitle = 'Salas';
ob_start();
?>

<div class="page-header">
    <h2>Salas</h2>
    <a href="index.php?action=salas_new" class="btn btn-primary">+ Nueva Sala</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Número</th>
            <th>Capacidad</th>
            <th>Tipo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($salas as $s): ?>
        <tr>
            <td><?= $s['id_sala'] ?></td>
            <td><?= $s['numero_sala'] ?></td>
            <td><?= $s['capacidad'] ?></td>
            <td><?= htmlspecialchars($s['tipo']) ?></td>
            <td>
                <a href="index.php?action=salas_edit&id=<?= $s['id_sala'] ?>">Editar</a>
                <a href="index.php?action=salas_delete&id=<?= $s['id_sala'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>