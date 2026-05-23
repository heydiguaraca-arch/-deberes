<?php
session_start();

// Validar si la variable de sesión existe
if (!isset($_SESSION['usuario'])) {
    // Si no existe, lo saca corriendo a la página de inicio
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil</title>
</head>
<body>
    <h1>Bienvenido/a, <?php echo htmlspecialchars($_SESSION['usuario']); ?>!</h1>
    <p>Esta información está guardada de forma segura en una variable de sesión en el servidor.</p>
    
    <!-- Enlace para destruir la sesión -->
    <a href="logout.php">Cerrar Sesión</a>
</body>
</html>