# Restaurant Ordering API (Laravel 13 / PHP 8.3)
# One container for container hosts: Nginx + PHP-FPM, public port from EXPOSE.
# Non-secret demo defaults live here so only APP_KEY and database credentials
# need to be entered in the host dashboard. Runtime variables override these values.
# Note: the live EthioDeploy demo auto-detects Laravel and does not use this file.
FROM serversideup/php:8.3-fpm-nginx AS vendor
COPY --chown=www-data:www-data composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-autoloader --no-scripts

FROM serversideup/php:8.3-fpm-nginx
ENV PHP_OPCACHE_ENABLE=1 \
    APP_NAME=Restaurant-Ordering \
    APP_ENV=production \
    APP_DEBUG=false \
    APP_URL=https://restaurant-management-ordering-system.ethiodeploy.app \
    LOG_CHANNEL=stderr \
    LOG_LEVEL=info \
    DB_CONNECTION=mysql \
    DB_PORT=4000 \
    DB_DATABASE=restaurant_ordering \
    MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt \
    CACHE_DRIVER=file \
    SESSION_DRIVER=file \
    QUEUE_CONNECTION=sync \
    BROADCAST_DRIVER=log \
    FILESYSTEM_DISK=public \
    CORS_ALLOWED_ORIGINS=https://restaurant-management-ordering-system.ethiodeploy.app \
    MAIL_MAILER=log \
    MAIL_FROM_ADDRESS=hello@example.com \
    MAIL_FROM_NAME=Restaurant-Ordering \
    DEMO_USER_PASSWORD=Demo@Restaurant2026! \
    DEMO_ADMIN_EMAIL=admin@restaurant.test \
    DEMO_CLIENT_EMAIL=client@restaurant.test \
    DEMO_DRIVER_EMAIL=driver@restaurant.test \
    DEMO_DRIVER_2_EMAIL=driver2@restaurant.test \
    L5_SWAGGER_GENERATE_ALWAYS=true \
    L5_SWAGGER_CONST_HOST=https://restaurant-management-ordering-system.ethiodeploy.app \
    PORT=8080 \
    AUTORUN_ENABLED=true \
    AUTORUN_LARAVEL_MIGRATION_SEED=true
COPY --chown=www-data:www-data --from=vendor /var/www/html/vendor ./vendor
COPY --chown=www-data:www-data . .
RUN composer dump-autoload --no-dev --optimize \
    && php artisan package:discover --ansi \
    && mkdir -p storage/api-docs storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache
EXPOSE 8080
