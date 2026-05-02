<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Sistema de Cine'; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ── Sidebar ─────────────────────────────────────────── -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <h1>Cine</h1>
        <span>Sistema de gestión</span>
    </div>

    <nav class="sidebar-nav">


    <!-- 🏠 Dashboard -->
<div class="sidebar-section">Inicio</div>

<a href="index.php?action=dashboard" class="<?= (($_GET['action'] ?? '') === 'dashboard') ? 'active' : '' ?>">
    <span class="nav-icon">🏠</span> Dashboard
</a>
        <!-- 🎬 Catálogos -->
        <div class="sidebar-section">Catálogos</div>

        <a href="index.php?action=peliculas" class="<?= (($_GET['action'] ?? '') === 'peliculas') ? 'active' : '' ?>">
            <span class="nav-icon">🎬</span> Películas
        </a>

        <a href="index.php?action=salas" class="<?= (($_GET['action'] ?? '') === 'salas') ? 'active' : '' ?>">
            <span class="nav-icon">🏢</span> Salas
        </a>

        <a href="index.php?action=asientos" class="<?= (($_GET['action'] ?? '') === 'asientos') ? 'active' : '' ?>">
            <span class="nav-icon">💺</span> Asientos
        </a>

        <a href="index.php?action=boletos"
class="<?= (($_GET['action'] ?? '') === 'boletos') ? 'active' : '' ?>">

    <span class="nav-icon">🎟️</span>

    Boletos

</a>
        <a href="index.php?action=combos"
class="<?= (($_GET['action'] ?? '') === 'combos') ? 'active' : '' ?>">
    <span class="nav-icon">🥤</span>
    Combos
</a>
        <a href="index.php?action=productos" class="<?= (($_GET['action'] ?? '') === 'productos') ? 'active' : '' ?>">
        <span class="nav-icon">🍿</span>Productos
</a>
<a href="index.php?action=estados_funcion"
class="<?= (($_GET['action'] ?? '') === 'estados_funcion') ? 'active' : '' ?>">

    <span class="nav-icon">🎬</span>

    Estados Función

</a>


        
        <!-- 👥 Personas -->
        <div class="sidebar-section">Personas</div>

        <a href="index.php?action=clientes" class="<?= (($_GET['action'] ?? '') === 'clientes') ? 'active' : '' ?>">
            <span class="nav-icon">👤</span> Clientes
        </a>

        <a href="index.php?action=usuarios" class="<?= (($_GET['action'] ?? '') === 'usuarios') ? 'active' : '' ?>">
            <span class="nav-icon">🧑‍💼</span> Usuarios
        </a>

        <!-- 🎟️ Operaciones -->
        <div class="sidebar-section">Operaciones</div>

        <a href="index.php?action=funciones" class="<?= (($_GET['action'] ?? '') === 'funciones') ? 'active' : '' ?>">
            <span class="nav-icon">🕒</span> Funciones
        </a>

        <a href="index.php?action=ventas" class="<?= (($_GET['action'] ?? '') === 'ventas') ? 'active' : '' ?>">
            <span class="nav-icon">💰</span> Venta de Boletos
        </a>

        <a href="index.php?action=facturas" class="<?= (($_GET['action'] ?? '') === 'facturas') ? 'active' : '' ?>">
            <span class="nav-icon">🧾</span> Facturas
        </a>


        </a>
<a href="index.php?action=metodos_pago"
class="<?= (($_GET['action'] ?? '') === 'metodos_pago') ? 'active' : '' ?>">

    <span class="nav-icon">💳</span>

    Métodos Pago

</a>
        <!-- ⚙️ Sistema -->
        <div class="sidebar-section">Sistema</div>

        <a href="index.php?action=roles" class="<?= (($_GET['action'] ?? '') === 'roles') ? 'active' : '' ?>">
            <span class="nav-icon">🔐</span> Roles
        </a>

     

    </nav>
</aside>

<!-- ── Contenido principal ─────────────────────────────── -->
<div class="main-wrapper">

    <header class="topbar">
        <span class="topbar-title"><?php echo $pageTitle ?? ''; ?></span>
        <span class="topbar-user">
            <?php echo $_SESSION['usuario_nombre'] ?? 'Usuario'; ?>
        </span>
    </header>

    <main class="page-content">
        <?php echo $content ?? ''; ?>
    </main>

</div>

</body>
</html>