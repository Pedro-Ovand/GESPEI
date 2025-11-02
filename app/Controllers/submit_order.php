<?php

session_start();

if (!isset($_SESSION['id_empleado']) || $_SESSION['id_rol'] != 1) { 
    header("Location: ../../index.php"); 
    exit;
}

include '../../public/Conexion_bd.php'; 

// 2. Obtener datos del formulario
$id_empleado_fk = $_SESSION['id_empleado']; 
$causa_pedido = $_POST['causa_pedido'];
$nombre_producto = $_POST['nombre_producto'];
$descripcion_causa = $_POST['descripcion_causa'];
$fecha_limite = $_POST['fecha_limite']; // Puede ser NULL, por eso la adaptamos
$cantidad = (int)$_POST['cantidad']; // Convertir a entero
$cod_interno_producto = $_POST['cod_interno_producto'];
$ubicacion_producto = $_POST['ubicacion_producto'];

// La fecha de envío se genera en el servidor
$fecha_envio = date("Y-m-d H:i:s"); 

// Si la fecha límite está vacía, la establecemos como NULL (si la columna lo permite)
if (empty($fecha_limite)) {
    $fecha_limite = NULL;
}

// 3. Crear la sentencia preparada (CLAVE DE SEGURIDAD)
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