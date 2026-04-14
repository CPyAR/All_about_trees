FROM php:8.4-apache


# ... the rest of your Dockerfile

# 1. Install system dependencies
RUN apt-get update && apt-get install -y \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

# 2. Get Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 3. APACHE FIX: Point Apache to the /public folder
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 4. Enable Apache rewrite
RUN a2enmod rewrite

WORKDIR /var/www/html

# 5. Copy files and set permissions
COPY . .
RUN chown -R www-data:www-data /var/www/html

CMD ["apache2-foreground"]