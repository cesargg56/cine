<!-- views/combos/new.php -->

<?php ob_start(); ?>

<div class="page-header">

    <div>

        <h2>Nuevo Combo</h2>

        <p>Registrar combo</p>

    </div>

</div>

<div class="card">

<form
action="index.php?action=combos_create"
method="POST"
>

<label>Nombre</label>

<input
type="text"
name="nombre"
required
>

<br><br>

<label>Descripción</label>

<textarea
name="descripcion"
></textarea>

<br><br>

<label>Precio</label>

<input
type="number"
step="0.01"
name="precio"
required
>

<br><br>

<button class="btn btn-primary">

    Guardar

</button>

</form>

</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>