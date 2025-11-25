<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>


# Examen parcial práctico

## Instalación y Uso

### Usuarios externos con acceso al repositorio
vdcriollo@espe.edu.ec

### 1. Clonar el repositorio
Descargar el proyecto y entrar en su carpeta: https://github.com/andy031002/pry_post_microservice.git
git clone https://github.com/andy031002/pry_post_microservice.git

cd PRY_POST_MICROSERVICIO

### 2. Instalar dependencias
Instalar los paquetes necesarios mediante Composer:
composer install

### 3. Configurar el entorno
Crear el archivo de configuración:
cp .env.example .env

Actualizar el archivo .env con los siguientes valores:

DB_CONNECTION=pgsql
DB_HOST=tu_host
DB_PORT=5432
DB_DATABASE=db_posts
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña

### 4. Generar la clave
Crear la clave interna de la aplicación:
php artisan key:generate

### 5. Ejecutar migraciones
Crear las tablas necesarias en la base de datos:
php artisan migrate


### 6. Desplegar el servicio
Iniciar el servidor de la aplicación indicando IP y puerto:
php artisan serve --host ip --port puerto

