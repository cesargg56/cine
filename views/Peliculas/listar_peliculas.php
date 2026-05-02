<?php
$pageTitle = 'Películas';

ob_start();
?>

<div class="page-header">
    <h2>Películas</h2>
    <a href="index.php?action=peliculas_new" class="btn btn-primary">+ Nueva Película</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Género</th>
            <th>Duración</th>
            <th>Clasificación</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($peliculas as $p): ?>
        <tr>
            <td><?= $p['id_pelicula'] ?></td>
            <td><?= htmlspecialchars($p['titulo']) ?></td>
            <td><?= htmlspecialchars($p['genero']) ?></td>
            <td><?= $p['duracion'] ?></td>
            <td><?= htmlspecialchars($p['clasificacion']) ?></td>
            <td>
                <a href="index.php?action=peliculas_edit&id=<?= $p['id_pelicula'] ?>">Editar</a>
                <a href="index.php?action=peliculas_delete&id=<?= $p['id_pelicula'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>