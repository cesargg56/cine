<?php ob_start(); ?>

<div class="page-header">

    <div>
        <h2>Editar Producto</h2>
        <p>Actualizar producto</p>
    </div>

</div>

<div class="card">

    <form action="index.php?action=productos_update" method="POST">

        <input
            type="hidden"
            name="id_producto"
            value="<?= $producto['id_producto'] ?>"
        >

        <div class="form-group">
            <label>Nombre</label>
            <input
                type="text"
                name="nombre"
                value="<?= htmlspecialchars($producto['nombre']) ?>"
                required
            >
        </div>

        <br>

        <div class="form-group">
            <label>Descripción</label>
            <textarea name="descripcion"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
        </div>

        <br>

        <div class="form-group">
            <label>Precio</label>
            <input
                type="number"
                step="0.01"
                name="precio"
                value="<?= $producto['precio'] ?>"
                required
            >
        </div>

        <br>

        <div class="form-group">
            <label>Stock</label>
            <input
                type="number"
                name="stock"
                value="<?= $producto['stock'] ?>"
                required
            >
        </div>

        <br>

        <button class="btn btn-primary">
            Actualizar
        </button>

    </form>

</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>
