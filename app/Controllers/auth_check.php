<?php
    session_start();

    if(!isset($_SESSION['id_empleado'])){ // Usaremos 'id_empleado' como clave, no 'No_control'
        // Simplemente redirige sin la alerta JS
        header("Location: ../auth/login.php"); // Asumiendo la ruta correcta
        die(); 
    }

    // Si la sesión existe, definimos las variables GLOBALES que usaremos en la vista:
$id_empleado = $_SESSION['id_empleado']; 
$id_rol = $_SESSION['id_rol']; 
    // Ahora tienes el ID del empleado que está viendo esta página, listo para usar.
?>
