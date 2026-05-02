<?php ob_start(); ?>

<div class="page-header">

    <div>
        <h2>Productos</h2>
        <p>Listado de productos del cine</p>
    </div>

    <a href="index.php?action=productos_new" class="btn btn-primary">
        Nuevo Producto
    </a>

</div>

<div class="card">

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach($productos as $producto): ?>

                <tr>

                    <td><?= $producto['id_producto'] ?></td>

                    <td><?= htmlspecialchars($producto['nombre']) ?></td>

                    <td><?= htmlspecialchars($producto['descripcion']) ?></td>

                    <td>Q <?= number_format($producto['precio'], 2) ?></td>

                    <td><?= $producto['stock'] ?></td>

                    <td>

                        <a
                            href="index.php?action=productos_edit&id=<?= $producto['id_producto'] ?>"
                            class="btn btn-outline"
                        >
                            Editar
                        </a>

                        <form
                            action="index.php?action=productos_delete"
                            method="POST"
                            style="display:inline-block"
                        >

                            <input
                                type="hidden"
                                name="id"
                                value="<?= $producto['id_producto'] ?>"
                            >

                            <button class="btn btn-primary">
                                Eliminar
                            </button>

                        </form>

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
