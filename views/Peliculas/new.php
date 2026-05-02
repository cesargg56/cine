<?php
$pageTitle = 'Nueva Película';

ob_start();
?>

<h2>Nueva Película</h2>

<form action="index.php?action=peliculas_create" method="POST">

    <label>Título</label>
    <input type="text" name="titulo" required>

    <label>Género</label>
    <input type="text" name="genero">

    <label>Duración</label>
    <input type="number" name="duracion">

    <label>Clasificación</label>
    <input type="text" name="clasificacion">

    <label>Fecha Estreno</label>
    <input type="date" name="fecha_estreno">

    <button type="submit">Guardar</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>