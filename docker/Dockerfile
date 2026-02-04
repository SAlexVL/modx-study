FROM php:8.2-apache

# Обновляем Linux внутри контейнера и ставим библиотеки для работы с картинками и архивами
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# Настраиваем и устанавливаем расширения PHP, нужные для MODX
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo_mysql mysqli zip opcache

# Включаем модуль rewrite для красивых URL (ЧПУ)
RUN a2enmod rewrite

# Устанавливаем права (чтобы веб-сервер мог создавать файлы)
RUN chown -R www-data:www-data /var/www/html