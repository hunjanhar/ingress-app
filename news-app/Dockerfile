FROM nginx:alpine

LABEL app="news-app"

RUN apk update && apk upgrade --no-cache

COPY . /usr/share/nginx/html
RUN chmod -R 755 /usr/share/nginx/html

RUN adduser -D -u 10001 appuser

RUN touch /var/run/nginx.pid && \
    chown -R appuser:appuser /var/run/nginx.pid \
                             /var/cache/nginx \
                             /var/log/nginx \
                             /etc/nginx/conf.d

USER 10001

EXPOSE 80