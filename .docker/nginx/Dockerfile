FROM nginx:1.22-alpine

ARG USER_ID=1000

RUN addgroup -g "$USER_ID" dev \
 && adduser -G dev -u "$USER_ID" -h /var/www -s /bin/bash -S dev
RUN touch /var/run/nginx.pid
RUN mkdir /socket

RUN apk add --no-cache \
  curl \
  nss-tools \
  openssl

RUN mkdir /etc/nginx/certs \
  && echo -e "\n\n\n\n\n\n\n" | openssl req -x509 -nodes -days 365 -newkey rsa:2048 -keyout /etc/nginx/certs/nginx.key -out /etc/nginx/certs/nginx.crt

ARG TARGETARCH

RUN cd /usr/local/bin/ \
  && curl -L https://github.com/FiloSottile/mkcert/releases/download/v1.4.3/mkcert-v1.4.3-linux-$TARGETARCH -o mkcert \
  && chmod +x mkcert

COPY ./conf/nginx.conf /etc/nginx/
COPY ./conf/default.conf /etc/nginx/conf.d/

RUN mkdir -p /etc/nginx/html /var/www/html \
  && chown -R dev:dev /etc/nginx /var/www /var/cache/nginx /var/run/nginx.pid /socket

EXPOSE 80

USER dev:dev

VOLUME /var/www

WORKDIR /var/www/html
