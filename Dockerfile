FROM php:8.3-cli

# Install system deps for MongoDB extension and git, unzip (for composer)
RUN apt-get update && apt-get install -y \
        git \
        unzip \
        libssl-dev \
        pkg-config \
    && rm -rf /var/lib/apt/lists/*

# Install MongoDB PHP extension via PECL
RUN pecl install mongodb \
    && docker-php-ext-enable mongodb

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer files and install dependencies (optimized for Docker layer cache)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

# Copy the rest of the application source
COPY . .

# Expose the PHP dev-server port
EXPOSE 8000

# Start the PHP built-in server
CMD ["php", "-S", "0.0.0.0:8000", "index.php"]


