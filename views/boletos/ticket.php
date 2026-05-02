<?php ob_start(); ?>

<div class="card">

<h1>CINEMA</h1>

<hr>

<p>
<strong>Boleto:</strong>
<?= $boleto['id_boleto'] ?>
</p>

<p>
<strong>Película:</strong>
<?= $boleto['titulo'] ?>
</p>

<p>
<strong>Asiento:</strong>
<?= $boleto['numero'] ?>
</p>

<p>
<strong>Estado:</strong>
<?= $boleto['estado'] ?>
</p>

<p>
<strong>Fecha:</strong>
<?= $boleto['fecha_compra'] ?>
</p>

<hr>

<button
onclick="window.print()"
class="btn btn-primary"
>
    Imprimir
</button>

</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>