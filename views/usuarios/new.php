<?php
$pageTitle = 'Nuevo Usuario';
ob_start();
?>

<div class="page-header">
    <h2>Nuevo Usuario</h2>
</div>

<form action="index.php?action=usuarios_create" method="POST">

    <label>Nombre</label>
    <input type="text" name="nombre" required>

    <label>Usuario</label>
    <input type="text" name="usuario" required>

    <label>Correo</label>
    <input type="email" name="correo">

    <label>Contraseña</label>
    <input type="password" name="contrasena" required>

    <label>Rol</label>
    <select name="id_rol">
        <?php foreach($roles as $r): ?>
            <option value="<?= $r['id_rol'] ?>">
                <?= htmlspecialchars($r['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Guardar</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>