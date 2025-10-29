#FROM php:7.4-apache
FROM php:5.6-apache

# Устанавливаем расширения для MySQL
#RUN docker-php-ext-install mysqli pdo pdo_mysql
RUN docker-php-ext-install mysql mysqli

# Включаем mod_rewrite (если в проекте были .htaccess)
RUN a2enmod rewrite

# (опционально) кидаем свой php.ini
#COPY php.ini /usr/local/etc/php/php.ini
