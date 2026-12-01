# GESPEI — Sistema de Gestión y Seguimiento de Pedidos Industriales

Plataforma web diseñada para centralizar, estandarizar y dar trazabilidad en tiempo real a los pedidos de fabricación en el sector industrial (especialmente enfocado en talleres de mangueras hidráulicas y manufactura). 

**GESPEI** sustituye el uso de canales de comunicación informales por un flujo de trabajo formal y auditable, eliminando la pérdida de datos y optimizando los tiempos de entrega entre las áreas operativas y administrativas.

---

## Características Principales

* **Trazabilidad de Pedidos:** Seguimiento detallado del ciclo de vida de cada orden de fabricación, desde su solicitud hasta su entrega final.
* **Control de Acceso por Roles:** Interfaces y permisos segmentados según las responsabilidades de cada usuario:
  * **Área de Ventas:** Registro de nuevas solicitudes de pedidos y consulta de disponibilidad/estatus para atención al cliente.
  * **Área de Taller:** Recepción de órdenes de trabajo, actualización de estados de producción, historial de fabricación y gestión de perfil operativo.
  * **Área de Supervisión:** Monitoreo global del flujo de trabajo, auditoría de tiempos y generación de reportes estadísticos.
* **Generación Documental:** Soporte para visualización y exportación de órdenes e informes en formato PDF.
* **Seguridad de la Información:** Gestión de sesiones autenticadas y control de permisos para garantizar la confidencialidad e integridad de los registros operativos.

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
└── README.md       # Documentación del proyecto.
