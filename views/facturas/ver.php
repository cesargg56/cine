<?php
$pageTitle = 'Detalle Factura';
ob_start();
?>

<h2>Factura #<?= $factura['id_factura'] ?></h2>

<p><strong>Cliente:</strong> <?= $factura['cliente'] ?></p>
<p><strong>Total:</strong> Q<?= $factura['total'] ?></p>
<h3>Boletos</h3>

<table>
    <thead>
        <tr>
            <th>Asiento</th>
            <th>Precio</th>
        </tr>
    </thead>
<tbody>
    <?php foreach($detalles as $d): ?>
    <tr>
        <td><?= $d['descripcion'] ?></td>
        <td>Q<?= $d['precio_unitario'] ?></td>
    </tr>
    <?php endforeach; ?>
</tbody>
</table>

<a href="index.php?action=facturas">Volver</a>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>