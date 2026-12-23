# Restaurant Ordering API (Laravel 10 / PHP 8.2)
# One container for SnapDeploy: Nginx + PHP-FPM, public port from EXPOSE.
FROM serversideup/php:8.2-fpm-nginx AS vendor
COPY --chown=www-data:www-data composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-autoloader --no-scripts

FROM serversideup/php:8.2-fpm-nginx
ENV PHP_OPCACHE_ENABLE=1 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    PORT=8080 \
    AUTORUN_ENABLED=true \
    AUTORUN_LARAVEL_MIGRATION_SEED=false
COPY --chown=www-data:www-data --from=vendor /var/www/html/vendor ./vendor
COPY --chown=www-data:www-data . .
RUN composer dump-autoload --no-dev --optimize \
    && php artisan package:discover --ansi \
    && mkdir -p storage/api-docs storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache
EXPOSE 8080
