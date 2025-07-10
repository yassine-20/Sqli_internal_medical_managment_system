FROM php:8.3-fpm

# Set main params
ARG BUILD_ARGUMENT_ENV=dev
ENV APP_HOME /var/www/html

# Install system dependencies, PHP modules & Symfony CLI
RUN apt-get update \
 && apt-get upgrade -y \
 && apt-get install -y --no-install-recommends \
    bash-completion \
    fish \
    procps \
    nano \
    git \
    unzip \
    libicu-dev \
    zlib1g-dev \
    libxml2 \
    libxml2-dev \
    libreadline-dev \
    supervisor \
    cron \
    sudo \
    libzip-dev \
    wget \
    librabbitmq-dev \
    libldap2-dev \
    libssl-dev \
    apt-transport-https \
    ca-certificates \
    curl \
    gnupg \
 && pecl install amqp \
 && docker-php-ext-configure pdo_mysql --with-pdo-mysql=mysqlnd \
 && docker-php-ext-configure intl \
 && docker-php-ext-configure ldap --with-libdir=lib/x86_64-linux-gnu/ \
 && docker-php-ext-install \
    pdo_mysql \
    mysqli \
    sockets \
    intl \
    opcache \
    zip \
    ldap \
 && docker-php-ext-enable amqp \
 # cleanup \
 && rm -rf /tmp/* \
 && rm -rf /var/lib/apt/lists/* \
 && apt-get clean

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN chmod +x /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER 1

# Enable Composer autocompletion
RUN composer completion bash > /etc/bash_completion.d/composer

# Set working directory
WORKDIR $APP_HOME

# Install APCu
RUN mkdir -p /usr/src/php/ext/apcu && \
    curl -fsSL https://pecl.php.net/get/apcu | tar xvz -C "/usr/src/php/ext/apcu" --strip 1 && \
    docker-php-ext-install apcu

# Install Xdebug
RUN pecl install xdebug-3.3.1 && \
    docker-php-ext-enable xdebug

# Enable coverage mode for Xdebug
RUN echo "xdebug.mode=coverage" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini && \
    echo "xdebug.start_with_request=yes" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini


# Additional security updates
RUN echo "deb http://security.debian.org/debian-security bullseye-security main contrib non-free" > /etc/apt/sources.list && \
    apt-get update && apt-get upgrade -y
RUN apt-get install -y git libxslt-dev libldap2-dev libssl-dev

# Verify LDAP installation (debug)
RUN php -m | grep ldap || echo "LDAP extension missing!" >&2

# Create LDAP config file explicitly (ensures it's loaded)
RUN echo "extension=ldap.so" > /usr/local/etc/php/conf.d/docker-php-ext-ldap.ini

# === CRON SUPPORT ===

# Copy the crontab file
COPY cron/crontab /etc/cron.d/symfony-cron

# Set permissions and install cron job
RUN chmod 0644 /etc/cron.d/symfony-cron \
    && crontab /etc/cron.d/symfony-cron

# Create log file
RUN touch /var/log/cron.log

## Install Symfony CLI
RUN curl -sS https://get.symfony.com/cli/installer | bash && \
    mv /root/.symfony5/bin/symfony /usr/local/bin/symfony

# ✅ Use CMD directly
CMD ["sh", "-c", "service cron start && php-fpm"]

USER root
