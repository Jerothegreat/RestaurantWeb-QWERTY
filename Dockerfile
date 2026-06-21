# Sakura Restaurant — PHP + Apache image for Render (Docker web service).
FROM php:8.2-apache

# MySQL drivers (app uses both PDO-mysql and mysqli)
RUN docker-php-ext-install pdo_mysql mysqli

# Apache modules: rewrite (A2A discovery + clean URLs), headers (security headers)
RUN a2enmod rewrite headers

# Allow .htaccess overrides in the web root
RUN printf '<Directory /var/www/html>\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>\n' > /etc/apache2/conf-available/app-override.conf \
    && a2enconf app-override

# Composer available for deterministic installs (vendor/ is committed, so this is a no-op fallback)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --optimize-autoloader 2>/dev/null || true \
    && chown -R www-data:www-data /var/www/html

# Render injects $PORT (default 10000). Make Apache listen on it at container start.
CMD sed -i "s/Listen 80/Listen ${PORT:-80}/" /etc/apache2/ports.conf \
    && sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT:-80}>/" /etc/apache2/sites-available/000-default.conf \
    && apache2-foreground
