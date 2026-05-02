<?php
$pageTitle = 'Roles';
ob_start();
?>

<div class="page-header">
    <h2>Roles</h2>
    <a href="index.php?action=roles_new" class="btn btn-primary">+ Nuevo Rol</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($roles as $r): ?>
        <tr>
            <td><?= $r['id_rol'] ?></td>
            <td><?= htmlspecialchars($r['nombre']) ?></td>
            <td>
                <a href="index.php?action=roles_edit&id=<?= $r['id_rol'] ?>">Editar</a>
                <a href="index.php?action=roles_delete&id=<?= $r['id_rol'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>