FROM php:8.2-fpm-alpine3.17

ARG USER_ID=1000

RUN addgroup -g 1000 dev  && adduser -G dev -u 1000 -D -h /var/www -s /bin/sh dev

RUN apk add --no-cache linux-headers nginx git unzip shadow zlib zlib-dev libpng-dev jpeg-dev freetype-dev libzip-dev icu-dev libwebp-dev libxml2-dev libxslt-dev libgcrypt-dev libpcap-dev libgd libcurl curl-dev openssl-dev oniguruma-dev

RUN rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp
RUN docker-php-ext-install -j$(nproc) mysqli pdo_mysql gd zip opcache bcmath intl soap xsl sockets ctype curl mbstring simplexml

RUN mkdir -p /etc/nginx/html /var/www/html /sock /var/log/nginx
RUN chown -R dev:dev /etc/nginx /var/www /var/log /usr/local/etc/php/conf.d /sock

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER 1

ENV COMPOSER_HOME /composer

ENV PATH $PATH:/composer/vendor/bin

# Error: /etc/nginx/modules/ngx_http_image_filter_module.so is not binary compatible
# COPY --from=nginx:1.22.1-alpine /etc/nginx/modules /etc/nginx/modules

RUN touch /var/run/nginx.pid
RUN chown -R dev:dev /var/log /var/lib /var/run/nginx.pid
