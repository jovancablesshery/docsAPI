FROM php:8.2.17-fpm

USER root

# update OS
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libicu-dev

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-configure \
    intl

RUN docker-php-ext-install \ 
    pdo \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    intl

# Use the default production configuration
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Get Composer
COPY --from=composer:2.6.5 /usr/bin/composer /usr/bin/composer

# Get Node JS
COPY --from=node:18.16.0 /usr/local/bin /usr/local/bin

# Get npm
COPY --from=node:18.16.0 /usr/local/lib/node_modules /usr/local/lib/node_modules

EXPOSE 9000

CMD ["php-fpm"]