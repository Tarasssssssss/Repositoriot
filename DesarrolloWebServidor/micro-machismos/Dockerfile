# La imagen base que va a usar para generar la nueva
FROM php:8.2-apache

# Añade el módulo PDO a la imagen para acceder poder a bd.
RUN docker-php-ext-install pdo pdo_mysql

EXPOSE 80