FROM php:8.2-cli

WORKDIR /app

# Install dependensi sistem & driver SQLite
RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    unzip \
    git \
    && docker-php-ext-install pdo pdo_sqlite

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy seluruh file proyek ke container
COPY . /app

# Install vendor laravel
RUN composer install --no-dev --optimize-autoloader

# Jalankan migration & seeder database SQLite
RUN touch database/database.sqlite \
    && php artisan migrate --force \
    && php artisan db:seed --force \
    && php artisan storage:link

EXPOSE 10000

# Jalankan server laravel
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=10000"]