# ModernHub - Dockerfile
# PHP 8.1 Apache with extensions for CodeIgniter 4

FROM php:8.2-apache

# Set working directory
WORKDIR /var/www/html

# Install system dependencies
ENV DEBIAN_FRONTEND=noninteractive
RUN rm -rf /var/lib/apt/lists/* && apt-get update && apt-get install -y \
    -o Dpkg::Options::="--force-confdef" \
    -o Dpkg::Options::="--force-confold" \
    git \
    unzip \
    libicu-dev \
    libzip-dev \
    libcurl4-openssl-dev \
    libonig-dev \
    libxml2-dev \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions required by CodeIgniter 4
RUN docker-php-ext-install \
    mysqli \
    pdo \
    pdo_mysql \
    mbstring \
    intl \
    xml \
    curl \
    bcmath \
    zip

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Configure Apache document root to point to the public directory
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/apache2.conf

# Allow .htaccess overrides
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Copy application source
COPY . .

# Install PHP dependencies
RUN composer --version && php -v
RUN composer install --no-interaction --no-ansi --optimize-autoloader --no-dev -vvv
RUN ls -la vendor

# Patch Boot.php to include BaseConfig before Modules
RUN sed -i "/require_once SYSTEMPATH . 'Modules\/Modules.php';/a\            require_once SYSTEMPATH . 'Config\/BaseConfig.php';" /var/www/html/vendor/codeigniter4/framework/system/Boot.php

# Copy missing default config files from framework (don't overwrite existing)
RUN cp -n /var/www/html/vendor/codeigniter4/framework/app/Config/*.php /var/www/html/app/Config/

# Copy error view templates from framework
RUN cp -r /var/www/html/vendor/codeigniter4/framework/app/Views/errors /var/www/html/app/Views/errors

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html/writable \
    && chmod -R 755 /var/www/html/writable

EXPOSE 80

CMD ["apache2-foreground"]
