FROM php:8.2-fpm

# Arguments
ARG WORKDIR=/var/www/html
ARG USER_ID=1000
ARG GROUP_ID=1000

# Env
ENV COMPOSER_ALLOW_SUPERUSER=1
ENV COMPOSER_MEMORY_LIMIT=-1

# Dépendances système et PHP
RUN apt-get update && apt-get install -y \
    git curl zip unzip libpng-dev libonig-dev libxml2-dev libzip-dev \
    libicu-dev libpq-dev \
    && docker-php-ext-configure intl \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd zip intl opcache \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Node.js + NPM via NodeSource
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && npm install -g npm@latest

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Utilisateur
RUN groupadd -g ${GROUP_ID} symfony \
    && useradd -u ${USER_ID} -g symfony -m symfony \
    && usermod -a -G www-data symfony

# Travail
WORKDIR ${WORKDIR}
COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini
RUN chown -R symfony:symfony ${WORKDIR}
USER symfony

EXPOSE 9000
CMD ["php-fpm"]
