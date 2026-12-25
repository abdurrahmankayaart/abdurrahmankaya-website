FROM php:8.2-apache

# Sistem araçları (composer paketleri için git + unzip şart)
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libjpeg62-turbo-dev libpng-dev libwebp-dev \
    && rm -rf /var/lib/apt/lists/*

# PHP eklentileri
RUN docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" pdo pdo_mysql mysqli gd exif

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Apache modülleri
RUN a2enmod rewrite headers deflate expires

# Apache: AllowOverride ve güvenlik başlıkları
RUN echo '<Directory /var/www/html>\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>\n\
Header always set X-Content-Type-Options "nosniff"\n\
Header always set X-Frame-Options "SAMEORIGIN"\n\
Header always set X-XSS-Protection "1; mode=block"' \
    > /etc/apache2/conf-available/site.conf \
    && printf '<Directory /var/www/html/uploads>\n  php_admin_flag engine off\n  AllowOverride None\n</Directory>\nServerTokens Prod\nServerSignature Off\n' > /etc/apache2/conf-available/zz-hardening.conf \
    && a2enconf zz-hardening \
    && a2enconf site

# PHP upload limitleri
RUN echo "upload_max_filesize=20M\npost_max_size=22M\nmemory_limit=256M" \
    > /usr/local/etc/php/conf.d/uploads.ini

# Hata ayrıntıları ve sürüm ziyaretçiye gösterilmez, yalnızca loga yazılır
RUN printf 'expose_php=Off\ndisplay_errors=Off\nlog_errors=On\n' > /usr/local/etc/php/conf.d/security.ini

# Kalıcı uploads klasörü (Coolify volume ile mount edilir)
RUN mkdir -p /var/www/html/uploads && chmod 777 /var/www/html/uploads

# Uygulama dosyaları
COPY html/ /var/www/html/

# Composer bağımlılıkları
WORKDIR /var/www/html
RUN composer install --no-dev --optimize-autoloader --no-interaction

# config.php uploads dışındaki dosyaları oku-yaz yap
RUN find /var/www/html -type f -name "*.php" -exec chmod 644 {} \; \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && chmod 777 /var/www/html/uploads

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --retries=3 \
    CMD curl -f http://localhost/ || exit 1
