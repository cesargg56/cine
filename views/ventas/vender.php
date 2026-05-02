<h1>Vender boleto</h1>

<form method="POST" action="index.php?action=venta_create">
    <input type="hidden" name="id_funcion" value="<?= $_GET['id_funcion'] ?>">

    <label>Cliente</label>
    <select name="id_cliente">
        <?php foreach ($clientes as $c): ?>
            <option value="<?= $c['id_cliente'] ?>">
                <?= $c['nombre'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Método de pago</label>
    <select name="id_metodo">
        <?php foreach ($metodos as $m): ?>
            <option value="<?= $m['id_metodo'] ?>">
                <?= $m['nombre'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Vender</button>
</form>