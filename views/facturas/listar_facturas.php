<?php
$pageTitle = 'Facturas';
ob_start();
?>

<div class="page-header">
    <h2>Facturas</h2>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Factura</th>
            <th>Cliente</th>
            <th>Usuario</th>
            <th>Total</th>
            <th>Fecha</th>
            <th>Ver</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($facturas as $f): ?>
        <tr>
            <td><?= $f['id_factura'] ?></td>
            <td><?= $f['numero_factura'] ?></td>
            <td><?= htmlspecialchars($f['cliente']) ?></td>
            <td><?= htmlspecialchars($f['usuario']) ?></td>
            <td>Q<?= $f['total'] ?></td>
            <td><?= $f['fecha'] ?></td>
            <td>
                <a href="index.php?action=facturas_ver&id=<?= $f['id_factura'] ?>">Ver</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>