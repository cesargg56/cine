<!-- views/combos/detalle.php -->

<?php ob_start(); ?>

<div class="page-header">

    <div>

        <h2>Detalle Combo</h2>

    </div>

</div>

<div class="card">

<table>

<thead>

<tr>

    <th>Producto</th>
    <th>Cantidad</th>

</tr>

</thead>

<tbody>

<?php foreach($productos as $p): ?>

<tr>

    <td>
        <?= $p['nombre'] ?>
    </td>

    <td>
        <?= $p['cantidad'] ?>
    </td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>


<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>