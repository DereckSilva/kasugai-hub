# syntax=docker/dockerfile:1.7

# Imagem de produção do Kasugai Hub (Alpine), consumida pelo ArgoCD.
# Etapas: dependências do Composer -> build do front com o Vite -> runtime com
# PHP-FPM + nginx (supervisord), servindo na porta 80.
# A imagem não leva .env: a configuração (APP_KEY, DB_*, REDIS_* etc.) vem das
# variáveis de ambiente do deployment.

ARG PHP_VERSION=8.4
ARG NODE_VERSION=24

############################################
# 1. Dependências do PHP (sem as de desenvolvimento)
############################################
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install \
        --no-dev \
        --no-scripts \
        --no-autoloader \
        --no-interaction \
        --no-progress \
        --prefer-dist \
        --ignore-platform-req=ext-*

COPY . .
RUN composer dump-autoload --no-dev --optimize --classmap-authoritative

############################################
# 2. Build do front (Vite + React + Tailwind)
############################################
FROM node:${NODE_VERSION}-alpine AS frontend

WORKDIR /app

COPY package.json package-lock.json .npmrc ./
RUN npm ci --no-audit --no-fund

COPY vite.config.js jsconfig.json ./
COPY resources ./resources
# O Tailwind lê as views de paginação do framework (@source no app.css).
COPY --from=vendor /app/vendor/laravel/framework/src/Illuminate/Pagination/resources/views ./vendor/laravel/framework/src/Illuminate/Pagination/resources/views
RUN npm run build

############################################
# 3. Runtime: PHP-FPM + nginx no Alpine
############################################
FROM php:${PHP_VERSION}-fpm-alpine AS runtime

COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/

RUN apk add --no-cache nginx supervisor \
    && install-php-extensions opcache pdo_pgsql redis pcntl intl bcmath \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && rm -f /usr/local/etc/php-fpm.d/zz-docker.conf

COPY <<'EOF' /usr/local/etc/php/conf.d/zz-app.ini
expose_php = Off
memory_limit = 256M
upload_max_filesize = 10M
post_max_size = 12M
opcache.enable = 1
opcache.memory_consumption = 128
opcache.max_accelerated_files = 20000
opcache.validate_timestamps = 0
EOF

COPY <<'EOF' /usr/local/etc/php-fpm.d/www.conf
[global]
error_log = /proc/self/fd/2
daemonize = no

[www]
user = www-data
group = www-data
listen = 127.0.0.1:9000
pm = dynamic
pm.max_children = 10
pm.start_servers = 2
pm.min_spare_servers = 1
pm.max_spare_servers = 3
clear_env = no
catch_workers_output = yes
decorate_workers_output = no
access.log = /dev/null
EOF

COPY <<'EOF' /etc/nginx/http.d/default.conf
server {
    listen 80 default_server;
    server_name _;
    root /var/www/html/public;
    index index.php;

    client_max_body_size 12M;
    server_tokens off;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    location /build/ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        try_files $uri =404;
    }

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    location ~ ^/index\.php(/|$) {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_split_path_info ^(.+\.php)(/.*)$;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_param DOCUMENT_ROOT $realpath_root;
        fastcgi_hide_header X-Powered-By;
        internal;
    }

    location ~ \.php$ { return 404; }
    location ~ /\.(?!well-known).* { deny all; }

    access_log /dev/stdout;
    error_log /dev/stderr warn;
}
EOF

COPY <<'EOF' /etc/supervisord.conf
[supervisord]
nodaemon=true
user=root
logfile=/dev/null
logfile_maxbytes=0
pidfile=/run/supervisord.pid

[program:php-fpm]
command=php-fpm --nodaemonize
autorestart=true
stdout_logfile=/dev/stdout
stdout_logfile_maxbytes=0
stderr_logfile=/dev/stderr
stderr_logfile_maxbytes=0

[program:nginx]
command=nginx -g "daemon off;"
autorestart=true
stdout_logfile=/dev/stdout
stdout_logfile_maxbytes=0
stderr_logfile=/dev/stderr
stderr_logfile_maxbytes=0
EOF

COPY <<'EOF' /usr/local/bin/entrypoint
#!/bin/sh
set -e

cd /var/www/html

# Os caches usam as variáveis de ambiente do container, então são gerados na subida.
php artisan optimize --no-interaction
chown -R www-data:www-data storage bootstrap/cache

exec "$@"
EOF

WORKDIR /var/www/html

COPY --chown=www-data:www-data --from=vendor /app ./
COPY --chown=www-data:www-data --from=frontend /app/public/build ./public/build

RUN chmod +x /usr/local/bin/entrypoint \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=20s --retries=3 \
    CMD wget -q -O /dev/null http://127.0.0.1/up || exit 1

ENTRYPOINT ["entrypoint"]
CMD ["supervisord", "-c", "/etc/supervisord.conf"]
