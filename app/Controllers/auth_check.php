<?php
    session_start();

header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
header("Pragma: no-cache"); // HTTP 1.0.
header("Expires: 0"); // Proxies.

    if(!isset($_SESSION['id_empleado'])){ // Usaremos 'id_empleado' como clave, no 'No_control'
        // Simplemente redirige sin la alerta JS
        header("Location: ../../index.html"); // Asumiendo la ruta correcta
        exit; // Asegura que el script se detenga aquí
    }

    // Si la sesión existe, definimos las variables GLOBALES que usaremos en la vista:
$id_empleado = $_SESSION['id_empleado']; 
$id_rol = $_SESSION['id_rol']; 
    // Ahora tienes el ID del empleado que está viendo esta página, listo para usar.
?>
