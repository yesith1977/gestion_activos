# MOV - Sistema de Gestión de Activos

## Descripción

MOV es un sistema de gestión de activos desarrollado para
administrar, consultar y controlar los movimientos de activos
dentro de una organización.

El proyecto cuenta con una aplicación web desarrollada en Laravel,
una API REST y clientes que permiten consultar información
desde diferentes plataformas.

## Tecnologías utilizadas

### Backend
- PHP
- Laravel
- PostgreSQL
- Laravel Sanctum
- API REST

### Aplicación web
- Laravel Blade
- HTML
- CSS
- JavaScript

### Aplicación de escritorio
- Python
- PyQt6
- Consumo de API REST

### Aplicación móvil
- Android
- Integración con la API Laravel

## Funcionalidades principales

- Autenticación de usuarios.
- Gestión de activos.
- Consulta de información de activos.
- Registro de movimientos.
- Consulta del historial de movimientos.
- Validación de movimientos.
- Recuperación de contraseñas.
- Acceso mediante API autenticada.

## Arquitectura

El sistema utiliza Laravel como backend principal.

Los clientes web, móvil y de escritorio interactúan
con los servicios del sistema.

La información se almacena en PostgreSQL.

## Estructura del proyecto

- app/Http/Controllers/Api/: Controladores de la API.
- app/Models/: Modelos de Laravel.
- config/: Configuración de la aplicación.
- database/migrations/: Migraciones de base de datos.
- resources/views/: Vistas de Laravel.
- routes/web.php: Rutas web.
- routes/api.php: Rutas de la API.

## Seguridad

El proyecto incorpora:

- Autenticación mediante Laravel.
- Tokens de acceso con Laravel Sanctum.
- Conexiones PostgreSQL mediante TLS.
- Variables de entorno para datos privados.
- Validaciones de acceso y movimientos.

Las credenciales y archivos privados no deben
publicarse en el repositorio.

## Instalación

### Requisitos

- PHP compatible con la versión de Laravel utilizada.
- Composer.
- PostgreSQL.
- Extensiones PHP requeridas por el proyecto.

### Preparación

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configurar las variables de entorno según el entorno
de instalación.

Las migraciones deben revisarse antes de ejecutarse
sobre una base de datos existente.

## Repositorio

Proyecto MOV - Sistema de Gestión de Activos.

Desarrollo y mantenimiento: Yesith Mondol.

## Estado del proyecto

Proyecto en desarrollo y mantenimiento.

Incluye aplicación web, API REST y clientes
para dispositivos móviles y escritorio.