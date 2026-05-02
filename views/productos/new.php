<?php ob_start(); ?>

<div class="page-header">

    <div>
        <h2>Nuevo Producto</h2>
        <p>Registrar producto</p>
    </div>

</div>

<div class="card">

    <form action="index.php?action=productos_create" method="POST">

        <div class="form-group">
            <label>Nombre</label>
            <input type="text" name="nombre" required>
        </div>

        <br>

        <div class="form-group">
            <label>Descripción</label>
            <textarea name="descripcion"></textarea>
        </div>

        <br>

        <div class="form-group">
            <label>Precio</label>
            <input type="number" step="0.01" name="precio" required>
        </div>

        <br>

        <div class="form-group">
            <label>Stock</label>
            <input type="number" name="stock" required>
        </div>

        <br>

        <button class="btn btn-primary">
            Guardar
        </button>

    </form>

</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>
