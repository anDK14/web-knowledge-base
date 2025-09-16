FROM composer:latest as build

# Install composer
WORKDIR /var/www/html/project

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

COPY . /var/www/html/project
RUN composer install --no-scripts --ignore-platform-reqs
#RUN composer dump-autoload --optimize

FROM php:7.4-fpm

# Install Package
RUN apt-get update -y && \
    apt-get install -y curl software-properties-common libmcrypt-dev iputils-ping telnet mc nmap mtr tcpdump net-tools libfreetype6-dev vim nano libjpeg62-turbo-dev libpng-dev libssl-dev gnupg libzip-dev nginx libmagickwand-dev --no-install-recommends && \
    pecl install imagick && docker-php-ext-enable imagick && \
    rm -rf /var/lib/apt/lists/* && \
    pecl install mongodb-1.11.1  && \
    echo "extension=mongodb.so" > /usr/local/etc/php/conf.d/ext-mongodb.ini && \
    docker-php-ext-install pdo_mysql iconv exif zip && \
    docker-php-ext-configure gd && \
    docker-php-ext-install gd && \
    echo "always_populate_raw_post_data=-1" > /usr/local/etc/php/conf.d/raw-post.ini

# add change datetime to jakarta
RUN unlink /etc/localtime && \
    ln -s /usr/share/zoneinfo/Asia/Jakarta /etc/localtime


# Set working directory
WORKDIR /var/www/html

RUN touch /usr/local/etc/php/conf.d/uploads.ini \
    && echo "upload_max_filesize = 15M;" >> /usr/local/etc/php/conf.d/uploads.ini \
    && echo "post_max_size = 15M;" >> /usr/local/etc/php/conf.d/uploads.ini

RUN touch /usr/local/etc/php/conf.d/memory-size.ini \
    && echo "memory_limit = 1G;" >> /usr/local/etc/php/conf.d/memory-size.ini 

COPY php-config/php.ini /usr/local/etc/php/
# Copy existing application directory permissions
# COPY . /var/www/html
COPY --from=build --chown=root:root /var/www/html/project /var/www/html

RUN chmod +x /var/www/html/nginx-conf/script.sh

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer config platform.php 7.4 \
 && composer require laravel/prompts:^0.1 --no-update \
 && composer update \
 && composer dump-autoload --no-scripts

# Expose port 9000 and start php-fpm server
ENTRYPOINT ["sh", "/var/www/html/nginx-conf/script.sh"]
