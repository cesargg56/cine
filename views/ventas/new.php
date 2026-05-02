<?php ob_start(); ?>

<div class="page-header">
    <h2>Nueva Venta (Cine)</h2>
</div>

<form method="POST" action="index.php?action=ventas_create">

    <!-- 👤 CLIENTE -->
    <label>Cliente</label>
    <select name="id_cliente" required>
        <option value="">Seleccione cliente</option>
        <?php foreach($clientes as $c): ?>
            <option value="<?= $c['id_cliente'] ?>">
                <?= $c['nombre'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <!-- 🎬 FUNCIÓN -->
    <label>Función</label>
    <select name="id_funcion" required>
        <option value="">Seleccione función</option>
        <?php foreach($funciones as $f): ?>
            <option value="<?= $f['id_funcion'] ?>">
                <?= $f['titulo'] ?> |
                Sala <?= $f['numero_sala'] ?> |
                <?= $f['fecha'] ?> <?= $f['hora'] ?> |
                Q<?= $f['precio'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <!-- 🪑 ASIENTO -->
    <label>Asiento</label>
    <select name="id_asiento" required>
        <option value="">Seleccione asiento</option>
        <?php foreach($asientos as $a): ?>
            <option value="<?= $a['id_asiento'] ?>">
                Fila <?= $a['fila'] ?> - Nº <?= $a['numero'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <!-- 🎟️ PRECIO BOLETO -->
    <label>Precio Boleto</label>
    <input type="number" step="0.01" name="precio_boleto" required>

    <br><br>

    <!-- 🍿 PRODUCTOS (MULTIPLES) -->
    <label>Productos</label>

    <div id="productos">
        <div class="producto-item">
            <select name="productos[0][id_producto]">
                <option value="">Seleccione producto</option>
                <?php foreach($productos as $p): ?>
                    <option value="<?= $p['id_producto'] ?>">
                        <?= $p['nombre'] ?> - Q<?= $p['precio'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="number" name="productos[0][cantidad]" value="1" min="1">
        </div>
    </div>

    <br>

    <!-- 💳 MÉTODO DE PAGO -->
    <label>Método de Pago</label>
    <select name="id_metodo_pago" required>
        <option value="">Seleccione método</option>
        <option value="1">Efectivo</option>
        <option value="2">Tarjeta</option>
        <option value="3">Transferencia</option>
    </select>


    <button type="submit">Guardar Venta</button>

</form>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>