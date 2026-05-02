<?php
$pageTitle = 'Nueva Función';
ob_start();
?>

<h2>Nueva Función</h2>

<form action="index.php?action=funciones_create" method="POST">

    <label>Película</label>
    <select name="id_pelicula" required>
        <?php foreach($peliculas as $p): ?>
            <option value="<?= $p['id_pelicula'] ?>">
                <?= htmlspecialchars($p['titulo']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Sala</label>
    <select name="id_sala" required>
        <?php foreach($salas as $s): ?>
            <option value="<?= $s['id_sala'] ?>">
                Sala <?= $s['numero_sala'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Estado de Función</label>
    <select name="id_estado_funcion" required>
        <option value="1">Activa</option>
        <option value="2">Cancelada</option>
        <option value="3">Finalizada</option>
    </select>

    <label>Fecha</label>
    <input type="date" name="fecha" required>

    <label>Hora</label>
    <input type="time" name="hora" required>

    <label>Precio</label>
    <input type="number" step="0.01" name="precio" required>

    <button type="submit">Guardar</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>