# ==============================================================================
# Stage 1: Install Composer dependencies (production optimized)
# ==============================================================================
FROM composer:2 AS vendor

WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts \
    --ignore-platform-reqs

# ==============================================================================
# Stage 2: Production PHP 8.5 + Apache Runtime (CodeIgniter 4)
# ==============================================================================
FROM php:8.5-apache

LABEL org.opencontainers.image.title="Yayasan Kerukunan Keluarga Muslim BSD (YKKMB)" \
      org.opencontainers.image.description="Website & CMS Yayasan Kerukunan Keluarga Muslim BSD — Al-Madinah Islamic Center KKMB" \
      org.opencontainers.image.source="https://github.com/Hbiiiii2/LP-YAYASAN-KKMB"

# Install required OS libraries & PHP extensions for CodeIgniter 4
RUN apt-get update && apt-get install -y --no-install-recommends \
        libicu-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libwebp-dev \
        libfreetype6-dev \
        libzip-dev \
        libonig-dev \
        curl \
        unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        intl \
        mysqli \
        pdo_mysql \
        mbstring \
        gd \
        zip \
    && a2enmod rewrite headers expires \
    && rm -rf /var/lib/apt/lists/*

# Configure Apache DocumentRoot -> /var/www/html/public
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php-prod.ini /usr/local/etc/php/conf.d/99-ykkmb.ini

WORKDIR /var/www/html

# Copy application source & vendor dependencies
COPY . /var/www/html
COPY --from=vendor /app/vendor /var/www/html/vendor

# Prepare runtime writable & upload directories
RUN mkdir -p \
        writable/cache \
        writable/logs \
        writable/session \
        writable/uploads \
        writable/debugbar \
        public/uploads/spmb \
        public/uploads/news \
        public/uploads/gallery \
        public/uploads/programs \
        public/uploads/teachers \
        public/uploads/about \
        public/uploads/principal \
    && chown -R www-data:www-data writable public/uploads \
    && chmod -R 775 writable public/uploads

# Entrypoint script (ensure Unix LF line endings)
COPY docker/entrypoint.sh /usr/local/bin/ykkmb-entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/ykkmb-entrypoint.sh \
    && chmod +x /usr/local/bin/ykkmb-entrypoint.sh

ENV CI_ENVIRONMENT=production \
    APACHE_DOCUMENT_ROOT=/var/www/html/public

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=20s --retries=3 \
    CMD curl -fsS http://127.0.0.1/ >/dev/null || exit 1

ENTRYPOINT ["/usr/local/bin/ykkmb-entrypoint.sh"]
CMD ["apache2-foreground"]
