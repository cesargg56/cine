<?php
$pageTitle = 'Usuarios';
ob_start();
?>

<div class="page-header">
    <h2>Usuarios</h2>
    <a href="index.php?action=usuarios_new" class="btn btn-primary">+ Nuevo Usuario</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Usuario</th>
            <th>Correo</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($usuarios as $u): ?>
        <tr>
            <td><?= $u['id_usuario'] ?></td>
            <td><?= htmlspecialchars($u['nombre']) ?></td>
            <td><?= htmlspecialchars($u['usuario']) ?></td>
            <td><?= htmlspecialchars($u['correo']) ?></td>
            <td><?= htmlspecialchars($u['rol']) ?></td>
            <td>
                <a href="index.php?action=usuarios_edit&id=<?= $u['id_usuario'] ?>">Editar</a>
                <a href="index.php?action=usuarios_delete&id=<?= $u['id_usuario'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>