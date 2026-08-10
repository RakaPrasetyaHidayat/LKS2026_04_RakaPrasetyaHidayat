# Dockerfile for Laravel 13 + Vite on Render
FROM php:8.3-cli

# System dependencies
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libicu-dev \
    curl \
    nodejs \
    npm \
  && rm -rf /var/lib/apt/lists/*

# PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring bcmath exif pcntl xml

# Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /var/www/html

# Copy app sources
COPY . .

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# Install node dependencies and build assets
RUN npm install && npm run build

# Setup Laravel environment and storage
RUN if [ ! -f .env ]; then cp .env.example .env; fi \
  && php artisan key:generate --force \
  && php artisan storage:link || true

EXPOSE 8000

# Render automatically provides $PORT; fall back to 8000 for local testing
CMD ["sh", "-lc", "php artisan serve --host=0.0.0.0 --port=${PORT:-8000}"]
