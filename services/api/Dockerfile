FROM php:8.5-fpm
RUN apt-get update && apt-get install -y --no-install-recommends nginx supervisor libpq-dev libonig-dev libzip-dev libxml2-dev unzip git && docker-php-ext-install pdo_pgsql mbstring zip pcntl dom xml xmlwriter && pecl install redis && docker-php-ext-enable redis && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY services/api/ .
RUN mkdir -p bootstrap/cache storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs && composer install --no-interaction --prefer-dist --no-dev --optimize-autoloader && chown -R www-data:www-data storage bootstrap/cache
COPY services/api/docker/php-fpm.conf /usr/local/etc/php-fpm.d/zz-swastholink.conf
COPY services/api/docker/php.ini /usr/local/etc/php/conf.d/zz-swastholink.ini
ENV PORT=8000
CMD ["sh", "/app/docker/start-http.sh"]
