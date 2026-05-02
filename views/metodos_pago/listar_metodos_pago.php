<?php
$pageTitle = 'Métodos de Pago';
ob_start();
?>

<div class="page-header">
    <h2>Métodos de Pago</h2>
    <a href="index.php?action=metodos_new" class="btn btn-primary">+ Nuevo Método</a>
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
        <?php foreach($metodos as $m): ?>
        <tr>
            <td><?= $m['id_metodo'] ?></td>
            <td><?= htmlspecialchars($m['nombre']) ?></td>
            <td>
                <a href="index.php?action=metodos_edit&id=<?= $m['id_metodo'] ?>">Editar</a>
                <a href="index.php?action=metodos_delete&id=<?= $m['id_metodo'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>