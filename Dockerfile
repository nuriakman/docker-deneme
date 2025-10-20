FROM php:8.2-apache

# PHP eklentilerini kur
RUN docker-php-ext-install pdo pdo_mysql mysqli
RUN a2enmod rewrite

# Gerekli sistem paketlerini kur
RUN apt-get update && apt-get install -y \
    libzip-dev \
    zip \
    && docker-php-ext-install zip

# Özel php.ini dosyasını kopyala
COPY config/php.ini /usr/local/etc/php/conf.d/custom.ini

# Geliştirme için hata ayıklama eklentileri (opsiyonel)
RUN pecl install xdebug && docker-php-ext-enable xdebug
