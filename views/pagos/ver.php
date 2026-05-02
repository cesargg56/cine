<?php
$pageTitle = 'Detalle de Pago';
ob_start();
?>

<div class="page-header">
    <h2>Pago #<?= $pago['id_pago'] ?></h2>
</div>

<div class="card">

    <p><strong>ID Factura:</strong> <?= $pago['id_factura'] ?></p>

    <p><strong>Método de pago:</strong> <?= htmlspecialchars($pago['metodo']) ?></p>

    <p><strong>Monto:</strong> Q<?= $pago['monto'] ?></p>

    <p><strong>Fecha de pago:</strong> <?= $pago['fecha_pago'] ?></p>

</div>

<a href="index.php?action=pagos">Volver</a>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>