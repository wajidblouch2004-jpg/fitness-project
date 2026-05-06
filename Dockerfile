FROM php:8.2-apache

# Zaroori system packages
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl

# PHP extensions install karein
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Apache configuration fix karein (Laravel ke liye)
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf
RUN a2enmod rewrite

# Composer copy karein
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Project files copy karein
WORKDIR /var/www/html
COPY . .

# Permissions set karein
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Dependencies install karein
RUN composer install --no-dev --optimize-autoloader

EXPOSE 80

CMD ["apache2-foreground"]
