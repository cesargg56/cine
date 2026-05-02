<?php ob_start(); ?>

<div class="page-header">

    <div>

        <h2>Boletos</h2>

        <p>Listado de boletos vendidos</p>

    </div>

</div>

<div class="card">

<table>

<thead>

<tr>

    <th>ID</th>
    <th>Película</th>
    <th>Asiento</th>
    <th>Estado</th>
    <th>Fecha</th>
    <th>Acciones</th>

</tr>

</thead>

<tbody>

<?php foreach($boletos as $boleto): ?>

<tr>

    <td>
        <?= $boleto['id_boleto'] ?>
    </td>

    <td>
        <?= $boleto['titulo'] ?>
    </td>

    <td>
        <?= $boleto['numero'] ?>
    </td>

    <td>
        <?= $boleto['estado'] ?>
    </td>

    <td>
        <?= $boleto['fecha_compra'] ?>
    </td>

    <td>

        <a
        class="btn btn-primary"
        href="
        index.php?action=boletos_ticket&id=
        <?= $boleto['id_boleto'] ?>
        "
        >
            Ticket
        </a>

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