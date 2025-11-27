# La imagen base que va a usar para generar la nueva imagen
FROM php:8.2-apache
# Añade el modulo PDO a la imagen para acceder poder a bd.
RUN docker-php-ext-install pdo pdo_mysql
# Expone el puerto 80 para acceder al servidor web Apache
EXPOSE 80



