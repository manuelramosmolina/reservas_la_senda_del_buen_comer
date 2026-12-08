# La Senda del Buen Comer · Sistema de reservas online

**Proyecto de Fin de Grado** del CFGS **Desarrollo de Aplicaciones Web (DAW)**
IES Al-Ándalus (Almería) · Curso 2026/2027 · Autor: **Manuel Ramos Molina**

Aplicación web para que los clientes de un restaurante reserven mesa online y el personal gestione la sala desde un panel. Sustituye a las reservas por teléfono: asigna las mesas automáticamente, evita las dobles reservas y avisa al cliente por email.

> Los datos del restaurante que aparecen en la aplicación (nombre, dirección, teléfono, NIF) son **ficticios**: es una demostración para el proyecto. La idea parte de un restaurante real de Alomartes (Granada).

## Funcionalidades

**Cliente**
- Registro con contraseña segura y confirmación del correo.
- Reserva en tres pasos: fecha, turno y hora, comensales y zona (interior o terraza).
- Asignación automática de mesa (une mesas para grupos) y alternativas si no hay sitio.
- «Mis reservas» con su estado y cancelación online hasta 2 horas antes.
- Mi perfil: editar datos, cambiar la contraseña, descargar o borrar la cuenta.
- Emails de reserva recibida, confirmada y rechazada.
- Web en español e inglés, modo claro y oscuro, y diseño responsive.

**Administrador**
- Agenda del día con tira de 14 días, ocupación por turno y filtros de un clic.
- Confirmar, rechazar, cancelar y marcar «no presentado».
- Gestión de mesas y de días cerrados (vacaciones, festivos, eventos).

## Tecnologías

| Parte | Tecnología |
| --- | --- |
| Backend | PHP 8.2 · Laravel 12 (MVC, Blade) |
| Frontend | Bootstrap 5.3 · CSS y JavaScript propios |
| Base de datos | MySQL 8.4 (en local también MariaDB con XAMPP) |
| Pruebas | PHPUnit (122 pruebas) |
| Despliegue | Docker Compose: PHP-FPM + Nginx + MySQL |

Las reglas del restaurante (horarios, días de cierre, máximo de comensales, antelación…) están en `config/restaurante.php` y se cambian sin tocar el código.

## Instalación en local (XAMPP)

```bash
composer install
cp .env.example .env
php artisan key:generate
# Crear la base de datos «reservas» (utf8mb4_unicode_ci) y poner sus datos en .env:
# DB_CONNECTION=mysql, DB_DATABASE=reservas, DB_USERNAME=root, DB_PASSWORD=
php artisan migrate --seed
php artisan serve          # http://127.0.0.1:8000
```

## Con Docker

```bash
cp .env.docker.example .env.docker   # rellenar contraseñas y APP_KEY
docker compose up -d --build
docker compose exec app php artisan migrate --seed --force
# http://localhost:8080
```

En el servidor, `.env.docker` lleva `APP_ENV=production` y contraseñas propias para los usuarios de demostración (`DEMO_ADMIN_PASSWORD` y `DEMO_CLIENTE_PASSWORD`): en producción el seeder no permite usar las de ejemplo.

## Usuarios de demostración (solo en local)

| Rol | Email | Contraseña |
| --- | --- | --- |
| Administrador | `admin@restaurante.test` | `Admin123!` |
| Cliente | `cliente@restaurante.test` | `Cliente123!` |

En local los emails no se envían: se escriben en `storage/logs/laravel.log` (o en `docker compose logs app`).

## Pruebas

```bash
php artisan test
```

## Estructura principal

```
app/Http/Controllers   Controladores (Cliente, Admin, autenticación, perfil, idioma)
app/Services           Lógica de negocio: disponibilidad, reservas y notificaciones
app/Enums              Estados de una reserva y sus transiciones
config/restaurante.php Reglas y datos del restaurante
resources/views        Vistas Blade
lang/                  Traducciones (en.json)
docker/                Configuración de Nginx, PHP y arranque del contenedor
tests/Feature          Pruebas automáticas
```

## Documentación

La memoria del proyecto explica el análisis, el diseño (casos de uso, base de datos, arquitectura), las pruebas, el despliegue y los manuales de configuración y de usuario.
