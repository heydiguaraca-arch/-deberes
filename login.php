<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capturamos el dato del formulario
    $nombre = $_POST['nombre_usuario'];
    
    // GUARDAR VARIABLE DE SESIÓN
    $_SESSION['usuario'] = $nombre;
    
    // Redirigir a la página protegida
    header("Location: perfil.php");
    exit();
}