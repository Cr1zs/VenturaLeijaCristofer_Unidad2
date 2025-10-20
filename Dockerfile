# Usamos la versión 8.2 de PHP con FPM, adecuada para tu proyecto.
FROM php:8.2-fpm

# Instalar dependencias del sistema y extensiones de PHP comunes
RUN apt-get update && apt-get install -y \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    mariadb-client \
    git \
    unzip \
  && docker-php-ext-install pdo pdo_mysql zip gd

# Instalar Composer (gestor de dependencias de PHP)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Establecer el directorio de trabajo
WORKDIR /var/www/html

# Si tu app usa Composer, puedes descomentar y ejecutar:
# RUN composer install --no-dev --optimize-autoloader

# Limpieza
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Se mantiene el proceso FPM en primer plano
CMD ["php-fpm"]