<?php require_once '../../app/Controllers/auth_check.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas</title>
    <link rel="stylesheet" href="../../public/assets/sales_area_style.css">
    <link rel="icon" type="image/png" href="../../img/logo_comind.png">
</head>

<?php 
$inc = include '../../public/Conexion_bd.php';

$pedidos_en_proceso_consulta = "
    SELECT 
        COUNT(p.id_pedido) AS total_en_proceso
    FROM 
        pedido p 
    JOIN 
        historial_pedido hp ON p.id_pedido = hp.id_pedido_fk
    WHERE
        hp.id_historial IN (
            SELECT MAX(id_historial)
            FROM historial_pedido
            GROUP BY id_pedido_fk
        )
        AND hp.estatus_actual = 'En proceso'
";

$resultado_proceso = mysqli_query($conexion, $pedidos_en_proceso_consulta);
$fila_proceso = mysqli_fetch_assoc($resultado_proceso);
$conteo_en_proceso = $fila_proceso['total_en_proceso'];

$listo_para_entrega_consulta = "
    SELECT 
        COUNT(p.id_pedido) AS lista_entrega
    FROM 
        pedido p 
    JOIN 
        historial_pedido hp ON p.id_pedido = hp.id_pedido_fk
    WHERE
        hp.id_historial IN (
            SELECT MAX(id_historial)
            FROM historial_pedido
            GROUP BY id_pedido_fk
        )
        AND hp.estatus_actual = 'Listo para entrega'
";

$resultado_entrega = mysqli_query($conexion, $listo_para_entrega_consulta);
$fila_entrega = mysqli_fetch_assoc($resultado_entrega);
$conteo_entrega = $fila_entrega['lista_entrega'];

$pedidos_completados_consulta = "
    SELECT 
        COUNT(p.id_pedido) AS pedidos_completados
    FROM pedido p
    INNER JOIN historial_pedido hp 
        ON p.id_pedido = hp.id_pedido_fk
    WHERE hp.id_historial = (
            SELECT MAX(hp2.id_historial)
            FROM historial_pedido hp2
            WHERE hp2.id_pedido_fk = p.id_pedido
        )
    AND hp.estatus_actual = 'Entregado'
    AND hp.fecha_actualizacion >= DATE_SUB(CURDATE(), INTERVAL 7 DAY);
";



$resultado_completados = mysqli_query($conexion, $pedidos_completados_consulta);
$fila_completados = mysqli_fetch_assoc($resultado_completados);
$conteo_completados = $fila_completados['pedidos_completados'];

?>

<body>


<?php
    $perfil = "SELECT nombre, ap_p, ap_m FROM empleado WHERE Id_empleado = $id_empleado";
    $resultado_perfil = mysqli_query($conexion, $perfil);
    $datos_empleado = mysqli_fetch_assoc($resultado_perfil);
    $nombre_empleado = $datos_empleado['nombre'] . ' ' . $datos_empleado['ap_p'] . ' ' . $datos_empleado['ap_m'];
    
?>
<!-- Encabezado de la pagina -->
    <header class="header">
        <div class="header-left">
            <img src="../../img/logo_comind.png" alt="Logotipo de la empresa" class="logo">
            <div class="header-text">
                <h1>Sistema de Gestión</h1>
                <p>Dashboard de ventas</p>
            </div>
        </div>

        <div class="header-right">
            <div class="header-text">
                    <p class="nombre-vendedor"><?php echo $nombre_empleado; ?></p>
                    <p>Vendedor</p>
            </div>
            
            <div class="profile-dropdown">
                <button class="profile-btn" id="profile-toggle">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-icon lucide-user"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </button>

                <div class="dropdown-content" id="profile-menu">
                    <a href="../../views/users/profile.php">Ver Perfil</a> 
                    <a href="../../app/Controllers/LogoutController.php">Cerrar Sesión</a>
                </div>
            </div>
        </div>

        
    </header>

<!-- Esta seccion son las cajas de estadisticas-->
    <div class="box-all">

        <div class="box-item">
            <div>
                <p>Pedidos en proceso</p>
                <p class="valor"><?php echo $conteo_en_proceso; ?></p>
            </div>
            <svg class="icon-refresh" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 -10 24 44"
                fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" />
                <path d="M21 3v5h-5" />
                <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16" />
                <path d="M8 16H3v5" />
            </svg>
        </div>


        <div class="box-item">
            <div>
                <p>Listo para entrega</p>
                <p class="valor"><?php echo $conteo_entrega; ?></p>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 -10 24 44" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon-package">
                <path
                    d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                <path d="M12 22V12" />
                <polyline points="3.29 7 12 12 20.71 7" />
                <path d="m7.5 4.27 9 5.15" />
            </svg>
        </div>


        <div class="box-item">
            <div>
                <p>Completados (Últimos 7 días)</p>
                <p class="valor"><?php echo $conteo_completados; ?></p>
            </div>

            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 -10 24 44" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon-check">
                <path
                    d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z" />
                <path d="m9 12 2 2 4-4" />
            </svg>
        </div>

    </div>



<!--Inicio de consulta SQL para poder generar el listado de pedidos recientes-->

    <?php
    $consulta = "SELECT 
    p.id_pedido, 
    p.cod_interno_producto, 
    p.fecha_envio, 
    a.fecha_asignacion,
    e.nombre,
    e.ap_p,
    e.ap_m,
    hp.estatus_actual 
FROM 
    pedido p 
-- CAMBIO CLAVE: Usamos LEFT JOIN para aceptar pedidos sin asignación
LEFT JOIN 
    asignacion_taller a ON p.id_pedido = a.id_pedido_fk
-- LEFT JOIN al empleado (Solo si hay asignación)
LEFT JOIN 
    empleado e ON a.id_empleado_taller_fk = e.id_empleado
-- El Historial es obligatorio, por lo que puede seguir siendo JOIN (siempre debe tener el estado inicial)
JOIN 
    historial_pedido hp ON p.id_pedido = hp.id_pedido_fk
WHERE
    hp.id_historial IN (
        SELECT MAX(id_historial)
        FROM historial_pedido
        GROUP BY id_pedido_fk
    )
ORDER BY 
    p.id_pedido DESC"

    ?>

    
<!--Inicio caja contenedora de los pedidos recientes, etapa 1 donde se muestra botones-->
    <div class="content-all">
        <div class="content-header">
            <p class="title-content">Pedidos Recientes</p>
            <button class="btn-new-order" onclick="window.location.href='pedido.html'">+  Crear nuevo pedido</button>
        </div>
        <div class="content-buttons">
            <form action="" method="get" class="busqueda">
                <input  class="search-input" type="text" name="busqueda" placeholder="Buscar por area, puesto o nombre de empresa..."> <br>
                <button class="search-btn" type="submit" name="enviar" value="Buscar">Buscar</button>
            </form>

            <select class="select-estatus" name="estatus" id="estatus-select">
                <option value="">Todos los estatus</option>
                <option value="pendiente">Notificado</option>
                <option value="completado">Recibido</option>
                <option value="completado">En proceso</option>
                <option value="completado">Listo para entrega</option>
                <option value="completado">Pendiente de refacciones</option>
                <option value="completado">Entregado</option>
                <option value="cancelado">Cancelado</option>
            </select>

            <select class="select-estatus" name="estatus" id="estatus-select">
                <option value="">Todos los tiempos</option>
                <option value="pendiente">Ultimos 7 dias</option>
                <option value="completado">Ultimos 30 dias</option>
            </select>
        </div>

<!--Inicio caja contenedora de los pedidos recientes, etapa 2 donde las cajas de informacion de cada pedido-->
        <section class="Pedidos-recientes">
            <p>ID del pedido</p>
            <p>Codigo Interno del Producto</p>
            <p>Empleado de Taller</p>
            <p>Fecha de Envio</p>
            <p>Fecha de Aceptacion</p>
            <p>Estatus</p>
        </section>

        <div class="boxes-container">
            <?php
            
            $resultado = mysqli_query($conexion, $consulta);
            if($resultado){

                while ($row = $resultado->fetch_array()){
                $Id_pedido = $row['id_pedido'];
                // ... otros campos ...
                
                // MANEJO DE LA ASIGNACIÓN Y EL NOMBRE DEL EMPLEADO:
                // Si el campo 'nombre' está vacío (NULL), asignamos el texto "Ninguno".
                if (empty($row['nombre'])) {
                    $Empleado_taller = "Ninguno";
                } else {
                    // Si tiene nombre, concatenamos normalmente
                    $Empleado_taller = $row['nombre'] . ' ' . $row['ap_p'] . ' ' . $row['ap_m'];
                }
                
                // MANEJO DE LA FECHA DE ACEPTACIÓN:
                // Si la fecha de asignación es NULL, mostramos "Pendiente"
                $Fecha_aceptacion = empty($row['fecha_asignacion']) ? "Pendiente" : $row['fecha_asignacion'];

                $Cod_interno = $row['cod_interno_producto'];
                $Fecha_envio = $row['fecha_envio'];
                $Estatus = $row['estatus_actual'];
        ?>

            <div class="box">
                <form action="PuestosEstudiante.php" method="POST">
                    <input type="hidden" name="id_vacante" value="<?php echo $Id_pedido; ?>">
                    <button type="submit" class="box-order">
                        <p><?php echo $Id_pedido; ?></p> 
                        <p><?php echo $Cod_interno ?> </p> 
                        <p><?php echo $Empleado_taller ?></p>  
                        <p><?php echo $Fecha_envio ?></p> 
                        <p><?php echo $Fecha_aceptacion ?></p> 
                        <p><?php echo $Estatus ?></p>
                    </button>
                </form>
            </div>
        
            <?php

            }
        }

    ?>
        </div>
    </div>

    <script src="../../public/assets/Js/app.js"></script>
</body>

</html>