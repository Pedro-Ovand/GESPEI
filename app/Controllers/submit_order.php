<?php
// CRÍTICO: Debe ser lo primero
session_start(); 
date_default_timezone_set('America/Mexico_City'); // Ajustar zona horaria para Veracruz

// 1. SEGURIDAD: Chequeo de Acceso y Permiso (Rol Venta = 1)
// Redirige si no está logueado O si el rol no es Venta (1)
if (!isset($_SESSION['id_empleado']) || $_SESSION['id_rol'] != 1) { 
    header("Location: ../../index.php"); 
    exit;
}

// 2. CONEXIÓN
include '../../public/Conexion_bd.php'; // Asumimos que $conexion es la variable activa
$id_empleado_fk = $_SESSION['id_empleado']; 

// 3. RECUPERACIÓN y SANITIZACIÓN DE DATOS DEL FORMULARIO
$causa_pedido = $_POST['causa_select'];
$ubicacion_producto = $_POST['Ubicacion'];
$nombre_producto = $_POST['nombre_producto'];
$descripcion_causa = $_POST['Contenido']; // Usando 'Contenido' del textarea
$cantidad = (int)$_POST['cantidad']; // Aseguramos que sea entero
$cod_interno_producto = $_POST['codigo']; // Usando 'codigo' del input

// Manejo de Fechas
$fecha_envio = date("Y-m-d H:i:s"); // Generamos la fecha de envío automática
$fecha_limite = empty($_POST['fecha_limite']) ? NULL : $_POST['fecha_limite']; // Permite que sea NULL

// 4. VALIDACIÓN BÁSICA
if (empty($causa_pedido) || empty($nombre_producto) || $cantidad < 1 || empty($descripcion_causa)) {
    header("Location: ../../views/area_venta/pedidoqqqq.html");
    exit;
}

// 5. SENTENCIA PREPARADA (Inserción Segura)
$query = "INSERT INTO pedido (
    id_empleado_fk, 
    causa_pedido, 
    nombre_producto, 
    descripcion_causa, 
    fecha_envio, 
    fecha_limite, 
    cantidad, 
    cod_interno_producto,
    ubicacion_producto
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($query);

if ($stmt === false) {
    header("Location: ../../views/area_venta/pedidowww.html");
    exit;
}

// Tipos de Datos: (i)d_empleado, (s)causa, (s)nombre, (s)desc, (s)envio, (s)limite, (i)cantidad, (s)codigo
$stmt->bind_param("isssssiss", 
    $id_empleado_fk, 
    $causa_pedido, 
    $nombre_producto, 
    $descripcion_causa, 
    $fecha_envio,
    $fecha_limite, 
    $cantidad, 
    $cod_interno_producto,
    $ubicacion_producto
);

// 6. EJECUCIÓN
if ($stmt->execute()) {
    
            $id_nuevo_pedido = mysqli_insert_id($conexion); 
    
    // El estado inicial solicitado
    $estatus_inicial = 'Notificado'; 
    $comentario_inicial = 'Pedido registrado por Ventas y Notificado a Taller.';

    $query_historial = "INSERT INTO historial_pedido (
        id_pedido_fk, 
        estatus_actual, 
        fecha_actualizacion, 
        comentario              /* <-- Campo opcional 'comentario' añadido */
    ) VALUES (?, ?, ?, ?)";

    $stmt_historial = $conexion->prepare($query_historial);

    if ($stmt_historial === false) {
        // Log de error
        error_log("Error al preparar historial: " . $conexion->error);
        header("Location: ../../views/area_venta/pedido.html");
        exit;
    }

    // Tipos de Datos: (i)d_pedido, (s)estatus, (s)fecha, (s)comentario
    $stmt_historial->bind_param("isss", 
        $id_nuevo_pedido,      // El ID del pedido recién creado
        $estatus_inicial,      // 'Notificado'
        $fecha_envio,          // La hora de registro
        $comentario_inicial    // Comentario por defecto
    );

    if ($stmt_historial->execute()) {
        // Éxito en ambas inserciones
        header("Location: ../../views/area_venta/index.php?status=success");
    } else {
        // Fallo en historial
        error_log("Error al ejecutar historial_pedido: " . $stmt_historial->error);
        header("Location: ../../views/area_venta/pedido.html?status=error_historial_exec");
    }
    
    $stmt_historial->close();
    
} else {
    console.log("Error al insertar en pedido: " . $conexion->error);
    header("Location: ../../views/area_venta/pedido.html");
}

$stmt->close();
mysqli_close($conexion);
exit; 
?>