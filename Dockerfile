# ------------------------------------------------------
# 1. Base PHP image with required extensions
# ------------------------------------------------------
FROM php:8.2-fpm

# System dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libpq-dev

# PHP extensions
RUN docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd zip

# ------------------------------------------------------
# 2. Install Composer
# ------------------------------------------------------
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# ------------------------------------------------------
# 3. Install Node.js (latest LTS)
# ------------------------------------------------------
RUN curl -fsSL https://deb.nodesource.com/setup_18.x | bash - \
    && apt-get install -y nodejs

# ------------------------------------------------------
# 4. Setup Laravel project
# ------------------------------------------------------
WORKDIR /var/www

COPY . .

# Install PHP dependencies
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# Install frontend dependencies
RUN npm install
RUN npm run build

# # ------------------------------------------------------
# # 5. Laravel setup
# # ------------------------------------------------------
# RUN php artisan key:generate

RUN chmod -R 777 storage bootstrap/cache

# ------------------------------------------------------
# 6. Expose port & start server
# ------------------------------------------------------
EXPOSE 10000

CMD php artisan serve --host=0.0.0.0 --port=10000
