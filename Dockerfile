# syntax=docker/dockerfile:1
# --- base: servidor y extensiones (install-php-extensions borra los compiladores al terminar) ---
FROM dunglas/frankenphp:1-php8.4-alpine AS base
RUN install-php-extensions pdo_pgsql intl zip opcache pcntl redis
WORKDIR /app

# --- builder: dependencias de producción ---
FROM base AS builder
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY src/composer.json src/composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction
COPY src/ .
RUN composer dump-autoload --no-dev --optimize

# --- test: solo para correr pruebas (docker build --target test) ---
FROM builder AS test
RUN composer install --prefer-dist --no-interaction

# --- runtime: imagen final, sin Composer, sin pruebas y sin root ---
FROM base AS runtime
RUN apk add --no-cache libcap \
 && setcap -r /usr/local/bin/frankenphp \
 && apk del libcap \
 && addgroup -S -g 10001 appuser && adduser -S -u 10001 -G appuser appuser
COPY --from=builder /app /app
RUN rm -rf /app/tests /app/phpunit*.xml \
 && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache /var/appkey /data/caddy /config/caddy \
 && chown -R appuser:appuser storage bootstrap/cache /var/appkey /data/caddy /config/caddy
COPY --chmod=755 entrypoint.sh /usr/local/bin/entrypoint
USER appuser
EXPOSE 8000
ENTRYPOINT ["entrypoint"]
CMD ["frankenphp", "php-server", "--root", "public/", "--listen", ":8000"]
