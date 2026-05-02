<?php
$pageTitle = 'Clientes';
ob_start();
?>

<div class="page-header">
    <h2>Clientes</h2>
    <a href="index.php?action=clientes_new" class="btn btn-primary">+ Nuevo Cliente</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($clientes as $c): ?>
        <tr>
            <td><?= $c['id_cliente'] ?></td>
            <td><?= htmlspecialchars($c['nombre']) ?></td>
            <td><?= htmlspecialchars($c['telefono']) ?></td>
            <td><?= htmlspecialchars($c['correo']) ?></td>
            <td>
                <a href="index.php?action=clientes_edit&id=<?= $c['id_cliente'] ?>">Editar</a>
                <a href="index.php?action=clientes_delete&id=<?= $c['id_cliente'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>