<?php
$pageTitle = 'Ventas';
ob_start();
?>

<div class="page-header">
    <h2>Ventas</h2>
    <a href="index.php?action=ventas_new" class="btn btn-primary">+ Nueva Venta</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID Factura</th>
            <th>Cliente</th>
            <th>Total</th>
        </tr>
    </thead>
<tbody>
    <?php foreach($ventas as $f): ?>
    <tr>
        <td><?= $f['id_venta'] ?></td>
        <td><?= htmlspecialchars($f['cliente']) ?></td>
        <td>Q<?= $f['total'] ?></td>
    </tr>
    <?php endforeach; ?>
</tbody>
</table>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>