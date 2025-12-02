FROM php:8.4-fpm-alpine

# Install dependencies and PHP extensions
RUN apk add --no-cache mysql-client libzip-dev $PHPIZE_DEPS \
    && docker-php-ext-install pdo_mysql zip \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del $PHPIZE_DEPS

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

EXPOSE 9000
CMD ["php-fpm"]

