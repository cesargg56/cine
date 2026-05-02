<?php
$pageTitle = 'Pagos';
ob_start();
?>

<div class="page-header">
    <h2>Pagos</h2>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Factura</th>
            <th>Método</th>
            <th>Monto</th>
            <th>Fecha</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($pagos as $p): ?>
        <tr>
            <td><?= $p['id_pago'] ?></td>
            <td><?= $p['id_factura'] ?></td>
            <td><?= htmlspecialchars($p['metodo']) ?></td>
            <td>Q<?= $p['monto'] ?></td>
            <td><?= $p['fecha_pago'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>