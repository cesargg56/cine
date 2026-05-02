<!-- views/combos/edit.php -->

<?php ob_start(); ?>

<div class="page-header">

    <div>

        <h2>Editar Combo</h2>

    </div>

</div>

<div class="card">

<form
action="index.php?action=combos_update"
method="POST"
>

<input
type="hidden"
name="id_combo"
value="<?= $combo['id_combo'] ?>"
>

<label>Nombre</label>

<input
type="text"
name="nombre"
value="<?= $combo['nombre'] ?>"
required
>

<br><br>

<label>Descripción</label>

<textarea
name="descripcion"
><?= $combo['descripcion'] ?></textarea>

<br><br>

<label>Precio</label>

<input
type="number"
step="0.01"
name="precio"
value="<?= $combo['precio'] ?>"
required
>

<br><br>

<button class="btn btn-primary">

    Actualizar

</button>

</form>

</div>


<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>