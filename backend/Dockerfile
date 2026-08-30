FROM php:8.3-fpm

# System dependencies
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    libzip-dev \
    libonig-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libxml2-dev \
    curl \
    zip \
    postgresql-client \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo pdo_pgsql zip xml mbstring \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Create working directory
WORKDIR /var/www/html

# Copy entrypoint
COPY docker/entrypoint/backend-entrypoint.sh /var/www/html/docker/entrypoint/backend-entrypoint.sh
RUN chmod +x /var/www/html/docker/entrypoint/backend-entrypoint.sh

# Expose port for artisan serve (used for simplicity)
EXPOSE 8000

CMD ["/var/www/html/docker/entrypoint/backend-entrypoint.sh"]
