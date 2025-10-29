<?php

session_start();

include '../../public/Conexion_bd.php';

    $correo = $_POST['email'];
    $contrasena = $_POST['password'];
    $contrasena = hash('sha512', $contrasena);

    $validar_login = mysqli_query($conexion, "SELECT correo_electronico_per 
        FROM empleado 
        WHERE correo_electronico_per='$correo' AND password='$contrasena'" );

    if(mysqli_num_rows($validar_login)>0){
        
        $datos = mysqli_fetch_assoc($validar_login);

    // Almacenar tanto el usuario como el Id_empresa en la sesión (otra tabla que registre cuando entraron)
    $_SESSION['email'] = $datos['correo_electronico_per'];
        header("location: ../../views/area_venta/index.html");
        exit;
    }else{
        echo '
        <script>
        alert("Usuario no existe, por favor verifique los datos introducidos");
        window.location = "../../index.html";
        </script>
        ';
        exit;
    }

?>