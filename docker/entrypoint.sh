#!/bin/sh
# Se ejecuta cada vez que arranca el contenedor de la aplicación.
set -e

# Las cachés se generan aquí y no al construir la imagen, porque dependen
# de las variables de entorno (.env.docker), que solo existen al arrancar.
php artisan config:cache
php artisan route:cache
php artisan view:cache

# PHP atiende las visitas con el usuario www-data: que pueda escribir en estas carpetas
chown -R www-data:www-data storage bootstrap/cache

exec "$@"
