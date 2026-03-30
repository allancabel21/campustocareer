# Use the official PHP image with needed extensions
FROM php:8.2-fpm

# Set working directory
WORKDIR /var/www/html

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# Copy Laravel files
COPY . .

# Install dependencies (optimized)
RUN composer install --no-dev --optimize-autoloader

# Clean old logs (prevents lag from large log files)
RUN rm -f storage/logs/*.log || true

# Cache Laravel configurations for speed
RUN php artisan config:cache \
    && php artisan route:cache \
    && php artisan view:cache

# Set correct permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage

# Expose Railway's port (8080)
EXPOSE 8080

# Disable debug mode for production
ENV APP_ENV=production
ENV APP_DEBUG=false

# Start Laravel on Railway’s port (no lag)
CMD php artisan serve --host=0.0.0.0 --port=${PORT:-8080}
