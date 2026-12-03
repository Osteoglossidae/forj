FROM dunglas/frankenphp:php8.4-bookworm

# Install dependensi sistem & ekstensi PHP yang dibutuhkan Laravel & PostgreSQL
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    && docker-php-ext-install pdo pdo_pgsql zip gd opcache \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Ambil Composer resmi
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Copy dependency files terlebih dahulu
COPY composer.json composer.lock ./

# Install dependensi PHP tanpa dev
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# Copy seluruh file proyek
COPY . .

# Buat autoload final
RUN composer dump-autoload --no-dev --optimize

# Berikan izin akses folder cache & storage
RUN chmod -R 777 storage bootstrap/cache

EXPOSE 80

# Jalankan FrankenPHP dengan file konfigurasi Caddyfile
CMD ["frankenphp", "run", "--config", "/app/Caddyfile"]