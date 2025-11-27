FROM dunglas/frankenphp:builder-php8.4

ARG USER_GID
ARG USER_UID

RUN groupmod -g $USER_GID www-data && \
    usermod -u $USER_UID -g $USER_GID www-data

RUN apt-get update && \
    apt-get upgrade -y && \
    rm -rf /var/lib/apt/lists/*

RUN install-php-extensions \
    intl \
    @composer

RUN mkdir -p /data/caddy && \
    chown -R www-data:www-data /data/caddy

COPY ./docker/caddy/Caddyfile /etc/caddy/Caddyfile

WORKDIR /var/www/html

HEALTHCHECK none

ENV SERVER_NAME=:80
EXPOSE 80

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]

USER www-data