FROM composer:latest as build

WORKDIR /var/www/html/project

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

COPY . /var/www/html/project
RUN composer install --no-scripts --no-interaction --prefer-dist --optimize-autoloader

# -------------------------------
# Use PHP 8.2 instead of 7.4
# -------------------------------
FROM php:8.2-fpm-bullseye

# Install system dependencies & PHP extensions
RUN apt-get update -y && \
    apt-get install -y \
        curl software-properties-common iputils-ping telnet mc nmap mtr tcpdump net-tools \
        libfreetype6-dev vim nano libjpeg62-turbo-dev libpng-dev libssl-dev gnupg libzip-dev \
        nginx libmagickwand-dev --no-install-recommends \
    && pecl install imagick \
    && docker-php-ext-enable imagick \
    && rm -rf /var/lib/apt/lists/* \
    && pecl install mongodb \
    && echo "extension=mongodb.so" > /usr/local/etc/php/conf.d/ext-mongodb.ini \
    && docker-php-ext-install pdo_mysql exif zip gd

# Set timezone to Jakarta
RUN ln -snf /usr/share/zoneinfo/Asia/Jakarta /etc/localtime && echo "Asia/Jakarta" > /etc/timezone

# Set working directory
WORKDIR /var/www/html

# PHP configuration tweaks
RUN echo "upload_max_filesize = 15M;" > /usr/local/etc/php/conf.d/uploads.ini \
 && echo "post_max_size = 15M;" >> /usr/local/etc/php/conf.d/uploads.ini \
 && echo "memory_limit = 1G;" > /usr/local/etc/php/conf.d/memory-size.ini

COPY php-config/php.ini /usr/local/etc/php/

# Copy app from build stage
COPY --from=build --chown=root:root /var/www/html/project /var/www/html

RUN chmod +x /var/www/html/nginx-conf/script.sh

# Expose port 9000 and start php-fpm server
ENTRYPOINT ["sh", "/var/www/html/nginx-conf/script.sh"]