<?php ob_start(); ?>

<div class="card">

<h2>Nuevo Estado</h2>

<br>

<form
method="POST"
action="index.php?action=estados_funcion_create"
>

<div class="form-group">

<label>Nombre</label>

<input
type="text"
name="nombre"
required
>

</div>

<br>

<button
class="btn btn-primary"
type="submit"
>
    Guardar
</button>

</form>

</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>