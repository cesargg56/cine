<?php ob_start(); ?>

<div class="card">

<h2>Editar Estado</h2>

<br>

<form
method="POST"
action="index.php?action=estados_funcion_update"
>

<input
type="hidden"
name="id_estado_funcion"
value="<?= $estado['id_estado_funcion'] ?>"
>

<div class="form-group">

<label>Nombre</label>

<input
type="text"
name="nombre"
value="<?= $estado['nombre'] ?>"
required
>

</div>

<br>

<button
class="btn btn-primary"
type="submit"
>
    Actualizar
</button>

</form>

</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>