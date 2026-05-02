<?php
$pageTitle = 'Detalle de Venta';
ob_start();
?>

<h2>Factura #<?= $factura['id_factura'] ?></h2>

<p><strong>Cliente:</strong> <?= htmlspecialchars($factura['cliente']) ?></p>
<p><strong>Usuario:</strong> <?= htmlspecialchars($factura['usuario']) ?></p>
<p><strong>Total:</strong> Q<?= $factura['total'] ?></p>
<p><strong>Fecha:</strong> <?= $factura['fecha'] ?></p>

<h3>Asientos Comprados</h3>

<table>
    <thead>
        <tr>
            <th>Asiento</th>
            <th>Precio</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($detalle as $d): ?>
        <tr>
            <td><?= $d['asiento'] ?></td>
            <td>Q<?= $d['precio'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<a href="index.php?action=ventas">Volver</a>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>