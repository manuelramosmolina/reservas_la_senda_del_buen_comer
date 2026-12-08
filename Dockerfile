# Imagen de la aplicación: PHP 8.2 (FPM) con Laravel y sus dependencias.
# Nginx y MySQL van en sus propios contenedores (ver docker-compose.yml).
FROM php:8.2-fpm-alpine

# Extensiones de PHP que necesita la aplicación: MySQL y caché de código
RUN docker-php-ext-install pdo_mysql opcache

# Composer, copiado de su imagen oficial
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Primero solo las dependencias: si no cambian, Docker reutiliza esta capa y la
# imagen se construye mucho más rápido.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

# Después, el código de la aplicación
COPY . .
RUN composer dump-autoload --optimize --no-dev \
    && chown -R www-data:www-data storage bootstrap/cache

# Configuración de PHP para producción
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-reservas.ini

# Al arrancar: prepara las cachés de Laravel y lanza PHP-FPM
COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint
ENTRYPOINT ["entrypoint"]
CMD ["php-fpm"]
