FROM php:8.3-apache

RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libzip-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    nodejs \
    npm \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo pdo_mysql mbstring xml fileinfo zip \
    && a2enmod rewrite

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader --ignore-platform-req=ext-gd

RUN npm install && npm run build

RUN chmod -R 777 storage bootstrap/cache

COPY .docker/apache.conf /etc/apache2/sites-available/000-default.conf

EXPOSE 80

RUN mkdir -p /var/www/html/public/assets/brands \
    /var/www/html/public/assets/editions \
    /var/www/html/public/assets/products \
    /var/www/html/public/assets/news \
    && chmod -R 777 /var/www/html/public/assets \
    && chmod -R 777 /var/www/html/storage \
    && chmod -R 777 /var/www/html/bootstrap/cache

CMD ["bash", "-c", "a2dismod mpm_event mpm_worker; a2enmod mpm_prefork; apache2-foreground"]