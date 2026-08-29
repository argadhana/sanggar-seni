FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    libpng-dev \
    libzip-dev \
    libpq-dev \
    libexif-dev \
    git \
    unzip \
    curl \
    nodejs \
    npm \
 && docker-php-ext-install pdo pdo_pgsql gd zip bcmath exif

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy app
COPY . /var/www/html

# Copy startup script
COPY bin/start.sh /var/www/html/bin/start.sh
RUN chmod +x /var/www/html/bin/start.sh

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# Build frontend if present
RUN if [ -f package.json ]; then npm ci && npm run build --if-present; fi

# Create storage link and set permissions at build time (best-effort)
RUN php artisan storage:link || true
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache || true

EXPOSE 8080

# Use the start script as entrypoint which ensures runtime directories exist
CMD ["sh", "-lc", "/var/www/html/bin/start.sh php artisan serve --host 0.0.0.0 --port ${PORT:-8080}"]
