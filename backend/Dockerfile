FROM php:8.2-fpm

# Установка системных зависимостей
# --no-install-recommends сильно сокращает число пакетов (избегаем mesa, wayland и т.п.)
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    curl \
    libpng-dev \
    libjpeg62-turbo-dev \
    libwebp-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libpq-dev \
    libldap2-dev \
    libzip-dev \
    ffmpeg \
    libssl-dev \
    pkg-config \
    && rm -rf /var/lib/apt/lists/*

# GD с поддержкой JPEG и WebP (нужно для Spatie MediaLibrary: конвертации thumb/medium/large)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) gd

# Остальные PHP расширения
RUN docker-php-ext-install pdo_pgsql pgsql mbstring exif pcntl bcmath zip ldap opcache

# Установка Redis расширения
RUN pecl install redis && docker-php-ext-enable redis

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Установка Xdebug
RUN pecl install xdebug-3.2.0 && docker-php-ext-enable xdebug

# Лимиты загрузки (LFM, видео): должны быть >= LFM folder_categories.file.max_size
RUN echo "upload_max_filesize=256M" >> /usr/local/etc/php/conf.d/99-uploads.ini \
    && echo "post_max_size=256M" >> /usr/local/etc/php/conf.d/99-uploads.ini

# Настройка Xdebug
RUN echo "xdebug.mode=debug" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.start_with_request=yes" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.client_host=host.docker.internal" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.client_port=9003" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.idekey=PHPSTORM" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.log=/var/log/xdebug.log" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini

# Настройка прав доступа
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Рабочая директория
WORKDIR /var/www/html

# Копирование файлов приложения
COPY . /var/www/html

# storage и bootstrap/cache нужны до composer install (package:discover пишет в bootstrap/cache)
RUN mkdir -p storage/logs storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Установка зависимостей (если composer.json существует)
RUN if [ -f "composer.json" ]; then composer install --no-dev --optimize-autoloader; fi

# Права для php-fpm (www-data)
RUN chown -R www-data:www-data storage bootstrap/cache

EXPOSE 9000 9003

CMD ["php-fpm"]
