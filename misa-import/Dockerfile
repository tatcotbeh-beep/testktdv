FROM php:8.1-apache

# Copy toàn bộ code vào container
COPY . /var/www/html/

# Cấp quyền
RUN chown -R www-data:www-data /var/www/html

# Mở port
EXPOSE 80

FROM php:8.1-apache

# Cài mysqli extension
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80