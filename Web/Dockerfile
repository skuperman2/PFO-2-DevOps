FROM php:8.1-apache

# Instalar mysqli
RUN docker-php-ext-install mysqli

# Copiar el código
COPY . /var/www/html/

# Ajustar permisos
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80