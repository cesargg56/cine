<?php ob_start(); ?>

<div class="card">

<h2>Editar Método</h2>

<br>

<form
method="POST"
action="index.php?action=metodos_update"
>

<input
type="hidden"
name="id_metodo"
value="<?= $metodo['id_metodo'] ?>"
>

<div class="form-group">

<label>Nombre</label>

<input
type="text"
name="nombre"
value="<?= $metodo['nombre'] ?>"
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