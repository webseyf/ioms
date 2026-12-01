FROM php:8.4-cli

# Install system dependencies & PHP extensions required by Laravel 13 + MySQL
RUN apt-get update && apt-get install -y \
    git unzip libpng-dev libjpeg-dev libfreetype6-dev libzip-dev libicu-dev libonig-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip intl \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy project files
COPY . .

# Install production PHP dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Ensure storage & cache permissions
RUN chmod -R 775 storage bootstrap/cache && chmod +x docker/start.sh

EXPOSE 8080

CMD ["bash", "docker/start.sh"]
