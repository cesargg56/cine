<?php
$pageTitle = 'Editar Función';
ob_start();
?>

<h2>Editar Función</h2>

<form action="index.php?action=funciones_update" method="POST">

    <input type="hidden" name="id" value="<?= $funcion['id_funcion'] ?>">

    <label>Película</label>
    <select name="id_pelicula" required>
        <?php foreach($peliculas as $p): ?>
            <option value="<?= $p['id_pelicula'] ?>"
                <?= $funcion['id_pelicula'] == $p['id_pelicula'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['titulo']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Sala</label>
    <select name="id_sala" required>
        <?php foreach($salas as $s): ?>
            <option value="<?= $s['id_sala'] ?>"
                <?= $funcion['id_sala'] == $s['id_sala'] ? 'selected' : '' ?>>
                Sala <?= $s['numero_sala'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Estado de Función</label>
    <select name="id_estado_funcion" required>
        <option value="1" <?= $funcion['id_estado_funcion'] == 1 ? 'selected' : '' ?>>Activa</option>
        <option value="2" <?= $funcion['id_estado_funcion'] == 2 ? 'selected' : '' ?>>Cancelada</option>
        <option value="3" <?= $funcion['id_estado_funcion'] == 3 ? 'selected' : '' ?>>Finalizada</option>
    </select>

    <label>Fecha</label>
    <input type="date" name="fecha" value="<?= $funcion['fecha'] ?>" required>

    <label>Hora</label>
    <input type="time" name="hora" value="<?= $funcion['hora'] ?>" required>

    <label>Precio</label>
    <input type="number" step="0.01" name="precio" value="<?= $funcion['precio'] ?>" required>

    <button type="submit">Actualizar</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>