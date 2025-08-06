FROM php:8.2-cli

RUN apt-get update && \
    apt-get install -y cron \
    git \
    unzip \
    zip

RUN apt-get update && \
    apt-get install -y libldap2-dev \
    && docker-php-ext-configure ldap --with-libdir=lib/x86_64-linux-gnu \
    && docker-php-ext-install ldap pdo pdo_mysql

RUN apt-get update && \
    apt-get install -y util-linux \
    supervisor \
    vim \
    procps

# Install APCu
RUN mkdir -p /usr/src/php/ext/apcu && \
    curl -fsSL https://pecl.php.net/get/apcu | tar xvz -C "/usr/src/php/ext/apcu" --strip 1 && \
    docker-php-ext-install apcu

COPY infra/cron/supervisord.conf /etc/supervisord.conf
COPY infra/cron/supervisord-once.conf /etc/supervisor/conf.d/

WORKDIR /var/www/html

COPY infra/cron/crontab.txt /etc/cron.d/symfony-cron
COPY infra/cron/archive_logs.sh /usr/local/bin/archive_logs.sh

RUN chmod 644 /etc/cron.d/symfony-cron && \
    chmod +x /usr/local/bin/archive_logs.sh && \
    touch /var/log/archive_cron.log /var/log/cron.log

CMD ["supervisord", "-c", "/etc/supervisord.conf"]
