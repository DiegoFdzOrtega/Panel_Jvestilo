# 🖥️ Sistema de Gestión de Control (JVestilo)

Este proyecto es una aplicación web de panel de administración desarrollada bajo la arquitectura **Cliente-Servidor**. Permite la gestión de usuarios y la visualización de datos dinámicos extraídos de una base de datos relacional.

## 📋 ¿Qué hace este proyecto?
El sistema ofrece un flujo de trabajo completo para la administración de datos:
1.  **Módulo de Autenticación:** Un sistema de Login seguro que valida credenciales contra una base de datos.
2.  **Seguridad por Sesión:** Protege las rutas internas (`admin.php` y `tabla.php`), impidiendo el acceso mediante URL si no hay un login activo.
3.  **Dashboard Administrativo:** Interfaz centralizada con menú lateral para navegación rápida.
4.  **Visualización Dinámica:** Generación automática de tablas HTML a partir de registros almacenados en MySQL.

## 🛠️ Requisitos del Sistema
Para ejecutar este proyecto localmente, necesitas:
* **Servidor Web:** Apache (incluido en XAMPP).
* **Intérprete:** PHP 8.2 o superior.
* **Gestor de BD:** MySQL / MariaDB.
* **Navegador:** Chrome, Firefox o Edge.

## 🚀 Guía de Instalación (Paso a Paso)

### 1. Preparar el Entorno
Descarga o clona este repositorio dentro de la carpeta raíz de tu servidor local:
`C:/xampp/htdocs/panel_jvestilo/`

### 2. Configurar la Base de Datos
1.  Inicia **XAMPP Control Panel** y activa los módulos **Apache** y **MySQL**.
2.  Accede a `localhost/phpmyadmin`.
3.  Crea una nueva base de datos llamada `panel_control`.
4.  Importa los siguientes registros (o ejecútalos en la pestaña SQL):
    ```sql
    CREATE TABLE usuarios (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(50), password VARCHAR(255));
    CREATE TABLE registros (id INT AUTO_INCREMENT PRIMARY KEY, nombre_proyecto VARCHAR(100), tecnologia VARCHAR(50), estado VARCHAR(20));
    INSERT INTO usuarios (nombre, password) VALUES ('diego', '1234');
    ```

### 3. Ejecución
Abre tu navegador y escribe la siguiente dirección:
`http://localhost/panel_jvestilo/index.php`

## 📁 Estructura de Archivos
* `index.php`: Punto de entrada y formulario de login.
* `config.php`: Configuración de la conexión PDO/MySQL.
* `admin.php`: Panel principal de bienvenida.
* `tabla.php`: Módulo de consulta de datos SQL.
* `estilo.css`: Hoja de estilos (Dark Mode) del sistema.
* `logout.php`: Script de destrucción de sesión.

## ✍️ Autor
* **Diego** - 1º DAM