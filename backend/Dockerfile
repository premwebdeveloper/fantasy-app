FROM php:8.2-apache

# Install system dependencies + Node.js + npm
RUN apt-get update && apt-get install -y \
    git zip unzip libzip-dev curl gnupg && \
    docker-php-ext-install pdo pdo_mysql zip && \
    curl -fsSL https://deb.nodesource.com/setup_20.x | bash - && \
    apt-get install -y nodejs && \
    node -v && npm -v

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy app files
COPY . /var/www/html
WORKDIR /var/www/html

# Set permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Copy vhost config
COPY ./vhost.conf /etc/apache2/sites-available/000-default.conf

# Install Composer
COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer

# Expose port 80
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]
