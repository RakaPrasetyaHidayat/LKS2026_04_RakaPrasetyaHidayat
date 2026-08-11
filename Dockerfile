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
    libpq-dev \
    curl \
    nodejs \
    npm \
    && rm -rf /var/lib/apt/lists/*

# PHP extensions
RUN docker-php-ext-install \
    pdo_pgsql \
    mbstring \
    bcmath \
    exif \
    pcntl \
    xml

# Composer
RUN curl -sS https://getcomposer.org/installer | php \
    -- --install-dir=/usr/local/bin \
    --filename=composer

WORKDIR /var/www/html

# Copy composer terlebih dahulu agar Docker bisa memanfaatkan Layer Caching
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction \
    --no-scripts \
    --prefer-dist

# Copy package.json untuk install NPM terlebih dahulu
COPY package.json package-lock.json* ./
RUN npm install

# Copy seluruh source code
COPY . .

# Jalankan npm build & composer scripts (seperti storage:link)
RUN npm run build
RUN composer run-script post-autoload-dump || true

# Buat folder runtime & atur permission
RUN mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    /tmp/laravel/views

RUN chmod -R 777 storage bootstrap/cache /tmp/laravel

EXPOSE 8000

# Jalankan cache & serve saat container start
CMD ["sh", "-c", "php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan serve --host=0.0.0.0 --port=${PORT:-8000}"]