# Infotec API

![API generica](https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1200&q=80)

## ¿Qué trata este proyecto?

Este proyecto es una API REST desarrollada con Laravel para gestionar información relacionada con eventos, ponentes y asistentes. Permite crear, listar, actualizar, eliminar y asociar recursos de forma sencilla a través de endpoints organizados.

## Funcionalidades principales

- Gestión de eventos
- Gestión de ponentes
- Gestión de asistentes
- Registro de asistentes a un evento
- Pruebas automatizadas con PHPUnit

## Rutas de la API

La API está disponible bajo el prefijo /api.

### Eventos
- GET /api/eventos
- POST /api/eventos
- GET /api/eventos/{id}
- PUT /api/eventos/{id}
- DELETE /api/eventos/{id}
- POST /api/eventos/{evento}/registrar-asistentes

### Ponentes
- GET /api/ponentes
- POST /api/ponentes
- GET /api/ponentes/{id}
- PUT /api/ponentes/{id}
- DELETE /api/ponentes/{id}

### Asistentes
- GET /api/asistentes
- POST /api/asistentes
- GET /api/asistentes/{id}
- PUT /api/asistentes/{id}
- DELETE /api/asistentes/{id}

## Pruebas

Para ejecutar las pruebas del proyecto, usa:

```bash
php artisan test
```

También puedes correr pruebas específicas de la API si lo necesitas.

## Correr el servidor

Para iniciar la aplicación localmente, ejecuta:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Una vez levantado, la API quedará disponible en:

```text
http://localhost:8000/api
```

## Requisitos

- PHP
- Composer
- Laravel

## Instalación

```bash
composer install
php artisan migrate
```
