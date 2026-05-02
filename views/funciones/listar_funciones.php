<?php
$pageTitle = 'Funciones';
ob_start();
?>

<div class="page-header">
    <h2>Funciones</h2>
    <a href="index.php?action=funciones_new" class="btn btn-primary">+ Nueva Función</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Película</th>
            <th>Sala</th>
            <th>Estado</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Precio</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($funciones as $f): ?>
        <tr>
            <td><?= $f['id_funcion'] ?></td>
            <td><?= htmlspecialchars($f['titulo']) ?></td>
            <td><?= $f['numero_sala'] ?></td>
            <td><?= $f['estado'] ?? 'Sin estado' ?></td>
            <td><?= $f['fecha'] ?></td>
            <td><?= $f['hora'] ?></td>
            <td>Q<?= $f['precio'] ?></td>
            <td>
                <a href="index.php?action=funciones_edit&id=<?= $f['id_funcion'] ?>">Editar</a>
                <a href="index.php?action=funciones_delete&id=<?= $f['id_funcion'] ?>" 
                   onclick="return confirm('¿Eliminar?')">
                   Eliminar
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>