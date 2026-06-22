# 🏀 BasketMVC - Sistema de Gestión de Torneos de Básquetbol

¡Bienvenido a **BasketMVC**! Este es un sistema web completo diseñado para automatizar y gestionar el control de torneos de básquetbol, administración de equipos, estadísticas de jugadores y programación de partidos.

Desarrollado bajo la arquitectura **MVC (Modelo-Vista-Controlador)**, el proyecto destaca por mantener una separación limpia entre la lógica de negocio y la interfaz de usuario, garantizando un código escalable, ordenado y profesional.

---

## 🚀 Características Principales

* **💻 Panel de Administración (Dashboard):** Gestión total de usuarios (Administradores y Organizadores) con control de accesos.
* **📅 Control de Torneos y Jornadas:** Creación de torneos, asignación de patrocinadores, configuración de grupos y jornadas de juego.
* **🛡️ Gestión de Equipos y Jugadores:** Registro completo de escuadras con sus respectivos logotipos, plantillas de jugadores y fotografías.
* **📊 Estadísticas en Tiempo Real:** Tabla de posiciones (Standings), resultados por jornada y puntuaciones individuales.
* **📋 Módulo de Reportes:** Generación de cédulas de juego y reportes oficiales listos para imprimir mediante PDF.
* **⚡ Consumo de API Local:** Endpoints internos para la carga dinámica de información de jugadores y posiciones sin recargar la página.

---

## 🛠️ Tecnologías y Herramientas Utilizadas

El proyecto está construido utilizando un stack de desarrollo web nativo y robusto:

| Tecnología / Herramienta | Uso en el Proyecto |
| :--- | :--- |
| **PHP 8.x** | Lenguaje backend principal para toda la lógica del sistema. |
| **Arquitectura MVC** | Patrón de diseño para la organización limpia de Modelos, Vistas y Controladores. |
| **MySQL / PDO** | Base de datos relacional manejada con PDO para sentencias preparadas y seguridad contra SQL Injection. |
| **Bootstrap / CSS3** | Diseño e interfaz de usuario responsiva y moderna para los Dashboards. |
| **JavaScript (Fetch API)** | Peticiones asíncronas a la API interna para actualizar datos en tiempo real. |
| **FPDF Library** | Librería especializada para la generación dinámica de reportes en formato PDF. |

---

## 📂 Estructura del Proyecto (MVC)

El código fuente está organizado de forma estricta bajo el estándar arquitectónico:

* 📁 `config/` : Contiene la clase de conexión a la base de datos basada en PDO.
* 📁 `controllers/` : Controladores que manejan las peticiones del usuario (ej. `tournamentsController.php`, `playersController.php`).
* 📁 `models/` : Clases que interactúan con la base de datos y contienen la lógica de negocio.
* 📁 `views/` : Interfaces segmentadas por roles (Vistas de Administrador, Organizador y Públicas).
* 📁 `API/` : Endpoints encargados de retornar información en formato JSON.
* 📁 `libs/fpdf/` : Componentes para la exportación de documentos PDF.

---

## ⚙️ Requisitos e Instalación Local

Si deseas clonar este proyecto para revisar su estructura de forma local, sigue estos pasos:

1. **Clona el repositorio:**
```bash
   git clone [https://github.com/CinthiaMadueno/BasketMVC.git](https://github.com/CinthiaMadueno/BasketMVC.git)
```
2. **Monta el entorno:**
```bash
Mueve la carpeta a tu servidor local (por ejemplo, dentro de la carpeta htdocs en XAMPP).
```
3. **Configuración de Base de Datos:**
```bash
* Crea una base de datos MySQL en tu entorno local.
* Ve al archivo config/DataBase.php y configura tus credenciales locales (host, dbname, username, password).
