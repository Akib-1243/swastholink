FROM composer:2 AS vendor
WORKDIR /app
COPY services/api/composer.json services/api/composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-dev --no-scripts --optimize-autoloader

FROM php:8.5-fpm AS runtime
RUN apt-get update \
  && apt-get install -y --no-install-recommends nginx supervisor libpq-dev libzip-dev libpng-dev libjpeg62-turbo-dev ca-certificates \
  && docker-php-ext-configure gd --with-jpeg \
  && docker-php-ext-install -j2 pdo_pgsql zip pcntl gd \
  && php -r 'foreach (["dom","mbstring","xml","xmlwriter"] as $ext) if (!extension_loaded($ext)) exit(1);' \
  && rm -rf /var/lib/apt/lists/*

RUN pecl install redis-6.3.0 && docker-php-ext-enable redis

WORKDIR /app
COPY services/api/ .
COPY --from=vendor /app/vendor ./vendor

RUN mkdir -p bootstrap/cache storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
    /var/lib/nginx/body /var/lib/nginx/fastcgi /var/lib/nginx/proxy /var/log/nginx /tmp/nginx \
  && chown -R www-data:www-data /app/storage /app/bootstrap/cache /var/lib/nginx /var/log/nginx /tmp/nginx

COPY services/api/docker/php-fpm.conf /usr/local/etc/php-fpm.d/zz-swastholink.conf
COPY services/api/docker/php.ini /usr/local/etc/php/conf.d/zz-swastholink.ini

ENV PORT=8000 PGCONNECT_TIMEOUT=2
HEALTHCHECK --interval=15s --timeout=3s --retries=5 --start-period=20s \
  CMD php -r '$body = @file_get_contents("http://127.0.0.1:" . (getenv("PORT") ?: "8000") . "/api/health/live"); exit($body === false ? 1 : 0);'

USER www-data
CMD ["sh", "/app/docker/start-http.sh"]
