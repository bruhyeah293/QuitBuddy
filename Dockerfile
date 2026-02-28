FROM php:8.2-cli

# Cài đặt các thư viện hệ thống cần thiết
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl

# Cài đặt PHP extensions cho Laravel
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Cài đặt Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Cài đặt dependencies
RUN composer install --no-dev --optimize-autoloader

# Cấp quyền cho storage và cache (Quan trọng để không bị lỗi 500)
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Khởi chạy server
# Lưu ý: Railway cấp PORT qua biến môi trường, ta dùng biến $PORT
CMD php artisan serve --host=0.0.0.0 --port=${PORT:-8080}