# GESPEI — Sistema de Gestión y Seguimiento de Pedidos Industriales (MVP)

> **Estado del proyecto:** Producto Mínimo Viable (MVP) enfocado en validar el flujo principal de registro, trazabilidad y control operativo de pedidos.

Plataforma web desarrollada como **MVP** para centralizar, estandarizar y dar trazabilidad en tiempo real a los pedidos de fabricación en el sector industrial (especialmente enfocado en talleres de mangueras hidráulicas y manufactura). 

Esta primera versión funcional sustituye el uso de canales de comunicación informales por un flujo de trabajo estructurado y auditable, resolviendo la pérdida de información y validando la operación entre las áreas clave antes de escalar a módulos avanzados.

---

## Alcance del MVP y Características Principales

* **Trazabilidad Básica de Pedidos:** Seguimiento del ciclo de vida esencial de cada orden de fabricación, desde su registro hasta su cierre operativo.
* **Control de Acceso por Roles:** Interfaces y permisos segmentados según las funciones principales de cada área:
  * **Área de Ventas:** Registro de nuevas solicitudes de pedidos y consulta de estatus para atención al cliente.
  * **Área de Taller:** Recepción de órdenes de trabajo asignadas, actualización de estados de producción, historial básico y gestión de perfil operativo.
  * **Área de Supervisión:** Monitoreo general del flujo de trabajo, revisión de tiempos y generación de reportes operativos.
* **Generación Documental:** Visualización y exportación básica de órdenes e informes en formato PDF.
* **Seguridad de la Información:** Inicio de sesión autenticado y restricción de vistas por rol para proteger la integridad de los registros.

---

## Arquitectura y Tecnologías Utilizadas

El proyecto sigue una estructura modular separando la lógica de negocio, las vistas y los recursos públicos:

* **Backend:** PHP 8+
* **Base de Datos:** MySQL / MariaDB
* **Frontend:** HTML5, CSS3, JavaScript (ES6+)
* **Control de Versiones:** Git & GitHub

### Estructura del Proyecto

```text
GESPEI/
├── app/            # Lógica de negocio, controladores y conexión a base de datos
├── img/            # Recursos gráficos e identidad visual del sistema
├── PDF/            # Plantillas y generación de documentos/reportes
├── public/         # Hojas de estilo (CSS), scripts (JS) y assets públicos
├── views/          # Interfaces de usuario segmentadas por rol
│   ├── area_supervisor/
│   ├── area_taller/
│   └── area_venta/
├── index.php       # Punto de entrada y enrutamiento principal
└── README.md       # Documentación del proyecto
