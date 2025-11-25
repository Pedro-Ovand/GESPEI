// Obtener el elemento del botón por su ID
const botonVolver = document.getElementById('btnVolver');

// Función que define la funcionalidad
function manejarClicVolver() {
    console.log("Navegando a index.php...");

    // ESTA ES LA LÍNEA CLAVE: Redirige el navegador a la URL especificada
    // Esto es el equivalente a hacer clic en un enlace que apunta a index.php
    window.location.href = "../../../GESPEI/views/area_venta/index.php"; 
}

// Asociar la función al evento 'click' del botón
botonVolver.addEventListener('click', manejarClicVolver);