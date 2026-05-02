<?php
$pageTitle = 'Editar Usuario';
ob_start();
?>

<div class="page-header">
    <h2>Editar Usuario</h2>
</div>

<form action="index.php?action=usuarios_update" method="POST">

    <input type="hidden" name="id" value="<?= $usuario['id_usuario'] ?>">

    <label>Nombre</label>
    <input type="text" name="nombre" value="<?= $usuario['nombre'] ?>">

    <label>Usuario</label>
    <input type="text" name="usuario" value="<?= $usuario['usuario'] ?>">

    <label>Correo</label>
    <input type="email" name="correo" value="<?= $usuario['correo'] ?>">

    <label>Nueva Contraseña</label>
    <input type="password" name="contrasena" placeholder="Dejar vacío si no cambia">

    <label>Rol</label>
    <select name="id_rol">
        <?php foreach($roles as $r): ?>
            <option value="<?= $r['id_rol'] ?>"
                <?= $usuario['id_rol'] == $r['id_rol'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($r['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Actualizar</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>