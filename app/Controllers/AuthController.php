<?php

session_start();

include '../../public/Conexion_bd.php';

    $correo = $_POST['email'];
    $contrasena = $_POST['password'];
    $correo = mysqli_real_escape_string($conexion, $correo);

$consulta_login = "SELECT 
    id_empleado, 
    id_rol_fk,
    password
    FROM empleado 
    WHERE correo_electronico_per = '$correo' 
    LIMIT 1";

$validar_login = mysqli_query($conexion, $consulta_login);

if(mysqli_num_rows($validar_login) === 1){
    $datos_empleado = mysqli_fetch_assoc($validar_login);
    $hash_guardado = $datos_empleado['password'];

    // Utilizamos la función segura de PHP: password_verify()
    if(password_verify($contrasena, $hash_guardado)){
        
        // 5. INICIO DE SESIÓN EXITOSO Y GUARDADO DE DATOS CRUCIALES
        $_SESSION['id_empleado'] = $datos_empleado['id_empleado'];
        $_SESSION['id_rol'] = $datos_empleado['id_rol_fk'];
        
        // 6. REDIRECCIÓN AL DASHBOARD DEL ROL
        switch ($_SESSION['id_rol']) {
            case 1: // Venta
                header("Location: ../../views/area_venta/index.php"); 
                break;
            case 2: // Taller
                header("Location: ../../views/area_taller/index.html");
                break;
            case 3: // Supervisor
                header("Location: ../../views/area_supervisor/index.html");
                break;
            default:
                header("Location: ../../index.php?error=rol"); 
                break;
        }
        mysqli_close($conexion); // Cerramos la conexión al terminar
        exit;
    } 
} 

// ----------------------------------------------------
// 7. LOGIN FALLIDO
// ----------------------------------------------------
// Si llega aquí (usuario no existe O la contraseña es incorrecta)
echo '
<script>
    alert("Usuario o Contraseña incorrectos. Verifique los datos.");
    window.location = "../../index.html";
</script>
';
mysqli_close($conexion); // Cerramos la conexión
exit;

?>