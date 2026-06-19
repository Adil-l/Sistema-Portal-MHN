# ============================================================
#  BioBanco MHN — Dockerfile
#  PHP 8.4 + FPM + extensões Laravel
# ============================================================

FROM php:8.4-fpm-alpine

# ── Argumentos de build ──────────────────────────────────────
ARG UID=1000
ARG GID=1000

# ── Dependências do sistema ──────────────────────────────────
RUN apk add --no-cache \
    bash \
    curl \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    oniguruma-dev \
    icu-dev \
    mariadb-client \
    nodejs \
    npm \
    supervisor

# ── Extensões PHP necessárias para o Laravel ────────────────
RUN docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
    && docker-php-ext-install \
        pdo \
        pdo_mysql \
        mbstring \
        zip \
        exif \
        pcntl \
        bcmath \
        gd \
        intl \
        opcache

# ── Composer ────────────────────────────────────────────────
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# ── Configuração PHP para produção ──────────────────────────
COPY docker/php/php.ini /usr/local/etc/php/conf.d/biobanco.ini
COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini

# ── Utilizador não-root (mesma UID do host) ─────────────────
RUN addgroup -g ${GID} biobanco && \
    adduser -D -u ${UID} -G biobanco biobanco

# ── Directório de trabalho ───────────────────────────────────
WORKDIR /var/www/biobanco

# ── Copiar ficheiros do projecto ─────────────────────────────
COPY --chown=biobanco:biobanco . .

# ── Instalar dependências PHP ────────────────────────────────
RUN composer install \
        --no-dev \
        --no-interaction \
        --optimize-autoloader \
        --no-scripts

# ── Permissões de storage e cache ───────────────────────────
RUN mkdir -p storage/logs \
             storage/framework/cache \
             storage/framework/sessions \
             storage/framework/views \
             storage/app/public \
             bootstrap/cache \
    && chown -R biobanco:biobanco storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# ── Supervisor (gere PHP-FPM + queue worker) ────────────────
COPY docker/supervisor/supervisord.conf /etc/supervisord.conf

# ── Entrypoint (espera BD, migra, semeia, arranca serviços) ──
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

USER biobanco

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisord.conf"]