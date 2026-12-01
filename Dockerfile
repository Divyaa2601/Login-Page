
FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    $PHPIZE_DEPS \
    libssl-dev \
    libzip-dev \
    unzip \
    zip \
    && docker-php-ext-install pdo_mysql zip \
    && pecl install mongodb-1.21.4 redis \
    && docker-php-ext-enable mongodb redis \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction

CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-8080} -t ."]
