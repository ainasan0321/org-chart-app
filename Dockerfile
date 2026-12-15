FROM richarvey/nginx-php-fpm:3.1.6

RUN apk add --no-cache nodejs npm postgresql-dev \
    && docker-php-ext-install pdo_pgsql

COPY . /var/www/html

RUN touch /var/www/html/.env \
    && npm ci && npm run build

ENV SKIP_COMPOSER 1
ENV WEBROOT /var/www/html/public
ENV PHP_ERRORS_STDERR 1
ENV RUN_SCRIPTS 1
ENV REAL_IP_HEADER 1
ENV LOG_CHANNEL stderr
ENV LOG_LEVEL debug
ENV COMPOSER_ALLOW_SUPERUSER 1

# コンテナ起動時に毎回権限を777にし、キャッシュを消してからサーバーを起動する
CMD ["sh", "-c", "mkdir -p /var/www/html/storage/logs /var/www/html/storage/framework/sessions /var/www/html/storage/framework/views /var/www/html/storage/framework/cache && chmod -R 777 /var/www/html/storage /var/www/html/bootstrap/cache && php artisan config:clear && /start.sh"]
