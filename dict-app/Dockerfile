FROM php:8.2-alpine

LABEL app="dict-app"

RUN apk update && apk upgrade --no-cache

RUN a2enmod status 2>/dev/null || true

WORKDIR /var/www/html
COPY . /var/www/html/

RUN adduser -D -u 10001 appuser && \
    chown -R appuser:appuser /var/www/html

USER 10001

CMD ["php", "-S", "0.0.0.0:80", "-t", "/var/www/html"]