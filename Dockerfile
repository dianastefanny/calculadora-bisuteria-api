# Imagen del backend para desplegar en Koyeb (u otro servicio con Docker).
# Koyeb construye esta imagen en sus servidores a partir del repositorio de
# GitHub; no hace falta tener Docker instalado en la PC.

FROM php:8.3-apache

# Extensiones de PHP que necesitan Laravel y MySQL.
RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libzip-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring zip exif pcntl bcmath \
    && rm -rf /var/lib/apt/lists/*

# mod_rewrite para que funcionen las rutas de Laravel (/api/..., /privacidad).
RUN a2enmod rewrite

# Permite que Apache (www-data) lea los Secret Files de Render (/etc/secrets/ca.pem).
RUN (getent group 1000 || groupadd -g 1000 rendersecrets) \
    && usermod -aG 1000 www-data

# Apache sirve la carpeta public/ de Laravel.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Dependencias de producción, sin las de desarrollo ni pruebas.
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

# Apache (usuario www-data) escribe logs, caché y fotos en estas carpetas.
RUN chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80

# En cada arranque: limpia la caché de configuración (las variables vienen
# de Koyeb), aplica las migraciones pendientes en MySQL, crea el enlace
# public/storage para servir las fotos de los diseños y arranca Apache.
#
# Las fotos quedan en el disco del contenedor, que es temporal: se pierden
# al volver a desplegar. Los datos de MySQL (Aiven) sí se conservan.
CMD php artisan config:clear \
    && php artisan migrate --force \
    && php artisan storage:link --force \
    && apache2-foreground
