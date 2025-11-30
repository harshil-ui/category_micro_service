FROM php:8.2-fpm

# Install PHP extensions
RUN apt-get update && apt-get install -y \
    git curl zip unzip libzip-dev libpng-dev libonig-dev \
    && docker-php-ext-install pdo pdo_mysql zip gd

# Disable Xdebug if exists
RUN rm -f /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini || true

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copy only composer files for caching
COPY composer.json composer.lock ./

# Install dependencies (cached)
RUN composer install --no-dev --no-scripts --no-interaction --prefer-dist

# Now copy rest of the source code
COPY . /var/www

# Permissions
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

CMD ["php-fpm"]
