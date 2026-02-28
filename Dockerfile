FROM php:8.2-cli

# Cài đặt các thư viện hệ thống
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl

# Cài đặt PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Cài đặt Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Cài đặt dependencies
RUN composer install --no-dev --optimize-autoloader

# Cấp quyền cho Laravel (Fix lỗi 500 do Permission)
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache && \
    chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Lệnh khởi chạy: Tự động Migrate rồi mới chạy Serve
# ... các phần trên giữ nguyên ...

# Lệnh khởi chạy: Xóa cache -> Migrate -> Chạy server
CMD php artisan config:clear && php artisan cache:clear && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-8080}
