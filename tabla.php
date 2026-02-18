<?php
include('config.php');
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Tabla - JVestilo</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body style="display:block; padding:40px;">
    <h2>📊 Registros en Base de Datos</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Proyecto</th><th>Tecnología</th><th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM registros";
            $res = mysqli_query($conexion, $query);
            while($f = mysqli_fetch_assoc($res)) {
                echo "<tr>
                        <td>{$f['id']}</td>
                        <td>{$f['nombre_proyecto']}</td>
                        <td>{$f['tecnologia']}</td>
                        <td>{$f['estado']}</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
    <br>
    <a href="admin.php" style="color:#00ff88;">⬅️ Volver al Panel</a>
</body>
</html>