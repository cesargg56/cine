<?php
$pageTitle = 'Editar Película';

ob_start();
?>

<h2>Editar Película</h2>

<form action="index.php?action=peliculas_update" method="POST">

    <input type="hidden" name="id" value="<?= $pelicula['id_pelicula'] ?>">

    <label>Título</label>
    <input type="text" name="titulo" value="<?= $pelicula['titulo'] ?>">

    <label>Género</label>
    <input type="text" name="genero" value="<?= $pelicula['genero'] ?>">

    <label>Duración</label>
    <input type="number" name="duracion" value="<?= $pelicula['duracion'] ?>">

    <label>Clasificación</label>
    <input type="text" name="clasificacion" value="<?= $pelicula['clasificacion'] ?>">

    <label>Fecha Estreno</label>
    <input type="date" name="fecha_estreno" value="<?= $pelicula['fecha_estreno'] ?>">

    <button type="submit">Actualizar</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>