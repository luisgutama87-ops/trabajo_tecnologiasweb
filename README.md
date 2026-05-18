# Itineria Smart - Sistema de Gestión de Conductores

Este es un sistema web funcional desarrollado en PHP y MySQL diseñado para el registro, autenticación y gestión del perfil de conductores de una institución. El sistema permite administrar la asignación de equipos principales, abarcando desde camionetas de servicio institucional hasta maquinaria pesada.

## 📁 Estructura del Proyecto

El repositorio está organizado de la siguiente manera:

* **`index.php`**: Pantalla de bienvenida e inicio del sistema.
* **`registro.php`**: Formulario de registro de nuevos conductores con validaciones de duplicados.
* **`login.php`**: Módulo de autenticación seguro de usuarios.
* **`perfil.php`**: Zona privada donde el conductor visualiza sus datos y actualiza su vehículo asignado.
* **`cambiar_password.php`**: Formulario de actualización de contraseña con verificación de clave actual.
* **`logout.php`**: Script de cierre seguro de sesión que destruye variables y cookies de sesión.
* **`conexion.php`**: Configuración de la conexión centralizada a la base de datos MySQL mediante la extensión mysqli.
* **`estilos.css`**: Hoja de estilos encargada del diseño visual responsivo y efectos de fondo.
* **`imagenes/`**: Carpeta local que almacena los recursos visuales del sistema (fondos de vehículos).

## 🔒 Medidas de Seguridad Aplicadas

1.  **Protección contra Inyección SQL (SQLi):** Todas las consultas en el backend utilizan **Sentencias Preparadas** (`prepare` y `bind_param`), asegurando la integridad de la base de datos.
2.  **Criptografía de Contraseñas:** Las contraseñas se procesan mediante hashing seguro con el algoritmo nativo `password_hash()` al registrarse, y se validan con `password_verify()` en el inicio de sesión. Las claves nunca se guardan en texto plano.
3.  **Control estricto de Sesiones:** Las páginas protegidas verifican activamente la existencia de `$_SESSION['cedula']`. Si un usuario intenta acceder por URL sin loguearse, el sistema lo expulsa automáticamente al login.

## 🛠️ Requisitos del Sistema

Para ejecutar este proyecto de forma local, necesitas un entorno de desarrollo PHP local como **XAMPP** con los siguientes módulos activos:
* **PHP** 8.0 o superior
* **MySQL / MariaDB**
* Servidor Web **Apache**

## 🚀 Instalación y Prueba Local

Sigue estos pasos para montar el proyecto en tu computadora:

1.  **Clonar o descargar el repositorio:**
    Coloca la carpeta completa del proyecto dentro del directorio de tu servidor local:
    `C:\xampp\htdocs\trabajo_tecnologiasweb\`

2.  **Configurar la Base de Datos:**
    * Abre tu navegador e ingresa a `http://localhost/phpmyadmin/`.
    * Crea una base de datos nueva llamada `db_sistema` (o el nombre correspondiente configurado en tu `conexion.php`).
    * Crea la tabla `conductores` con los siguientes campos clave: `cedula` (PRIMARY KEY), `nombre`, `correo`, `password`, `tipo_licencia`, `vehiculo_asignado` y `fecha_registro` (TIMESTAMP DEFAULT CURRENT_TIMESTAMP).

3.  **Verificar la Conexión:**
    Abre el archivo `conexion.php` y asegúrate de que el usuario, contraseña y nombre de la base de datos coincidan con los tuyos de XAMPP.

4.  **Ejecutar la Aplicación:**
    Inicia los módulos de Apache y MySQL en el panel de control de XAMPP y accede desde tu navegador a la siguiente dirección:
    `http://localhost/trabajo_tecnologiasweb/index.php`
    * Importar el archivo `nombre_de_tu_archivo.sql` incluido en este repositorio para recrear automáticamente la base de datos y la tabla de conductores.
