<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Cinema</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <div class="dashboard-container">

        <h1>
            Bienvenido al sistema Cinema
        </h1>

        <p>
            Hola <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>
        </p>

        <div class="menu">

            <a href="index.php?action=logout" class="logout">
                Cerrar sesión
            </a>

        </div>

    </div>

</body>

</html>


<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>