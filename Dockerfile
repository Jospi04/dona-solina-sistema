FROM php:8.2-apache

# Instalar extensiones de PHP necesarias para MySQL
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Habilitar mod_rewrite de Apache para URLs amigables (opcional pero recomendado)
RUN a2enmod rewrite

# Establecer el directorio de trabajo
WORKDIR /var/www/html

# Ajustar permisos para que Apache pueda escribir si es necesario
RUN chown -R www-data:www-data /var/www/html
