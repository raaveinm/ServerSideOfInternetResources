FROM php:8.2-apache
EXPOSE 80
RUN docker-php-ext-install pdo pdo_mysql mysqli
