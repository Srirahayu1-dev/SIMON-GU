
# PHP dan FrankenPHP
FROM dunglas/frankenphp:1-php8.4-bookworm AS base

WORKDIR /app

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions pdo_mysql mbstring bcmath gd intl zip exif opcache \
    && printf 'upload_max_filesize=12M\npost_max_size=13M\n' > "$PHP_INI_DIR/conf.d/uploads.ini"

# Tahap instalasi Composer
FROM base AS dependencies

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader \
    --prefer-dist

COPY . .

RUN mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    bootstrap/cache \
    && composer dump-autoload --no-dev --classmap-authoritative

# Tahap build frontend
FROM node:22-bookworm-slim AS assets

WORKDIR /app

COPY package.json ./

RUN npm install

COPY . .

RUN npm run build

# Tahap aplikasi produksi
FROM base AS runtime

COPY --from=dependencies --chown=www-data:www-data /app /app

COPY --from=assets --chown=www-data:www-data /app/public/build /app/public/build

COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile

RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy \
    && chown -R www-data:www-data /app/storage /app/bootstrap/cache

ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr

USER www-data

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]