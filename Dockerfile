FROM php:8.5-cli

RUN apt-get update && apt-get install -y \
    git unzip libpq-dev nodejs npm \
    && docker-php-ext-install pdo pdo_pgsql

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer install --optimize-autoloader --no-interaction --ignore-platform-reqs --no-scripts
RUN npm ci && npm run build

RUN chmod -R 777 storage bootstrap/cache

CMD sh -c "(php artisan package:discover --ansi && php artisan config:clear && php artisan migrate --force && php artisan db:seed --force) & php artisan serve --host=0.0.0.0 --port=${PORT:-10000}"