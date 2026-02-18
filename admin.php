<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Admin - JVestilo</title>
    <link rel="stylesheet" href="estilo.css">
    <style>
        body { display: flex; align-items: stretch; height: 100vh; flex-direction: row; }
        .sidebar { width: 250px; background: #111; padding: 20px; border-right: 1px solid #333; }
        .main-content { flex-grow: 1; padding: 40px; background: #1a1a1a; }
        nav a { display: block; color: #00ff88; text-decoration: none; padding: 15px 0; border-bottom: 1px solid #222; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>🛠️ Panel</h2>
        <nav>
            <a href="admin.php">🏠 Inicio</a>
            <a href="tabla.php">📊 Ver Registros</a>
            <a href="logout.php" style="color: #ff4444;">🚪 Cerrar Sesión</a>
        </nav>
    </div>
    <div class="main-content">
        <h1>Bienvenido, <?php echo $_SESSION['usuario']; ?></h1>
        <div style="background:#2a2a2a; padding:20px; border-radius:8px;">
            <p>Este es tu panel de control gestionado con <strong>JVestilo</strong>.</p>
        </div>
    </div>
</body>
</html>