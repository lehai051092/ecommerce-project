FROM repo.volio.vn/tech/sw-nginx-php8.2-fpm-custom

COPY .docker/php/conf/msmtprc /etc/msmtprc
COPY .docker/php/conf/php.ini $PHP_INI_DIR
COPY .docker/php/conf/php-fpm.conf /usr/local/etc/php-fpm.conf
COPY .docker/php/conf/www.conf /usr/local/etc/php-fpm.d/www.conf

COPY .docker/nginx/nginx.conf /etc/nginx/nginx.conf
COPY .docker/nginx/conf.d/default.prod.conf /etc/nginx/conf.d/default.conf

VOLUME /var/www

WORKDIR /var/www/html

COPY . .

RUN composer install

RUN chmod +x bin

RUN sh bin/deploy.sh

RUN chown -R dev:dev scripts var vendor pub generated
RUN chmod +x scripts

EXPOSE 80

USER dev:dev

ENTRYPOINT [ "scripts/startup.sh" ]
