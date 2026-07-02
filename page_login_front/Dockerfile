FROM php:8.2-fpm-alpine
RUN apk add --no-cache nginx && docker-php-ext-install pdo_mysql
COPY default.conf /etc/nginx/http.d/default.conf
COPY . /var/www/html/
COPY docker-entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh
EXPOSE 80
ENTRYPOINT ["/entrypoint.sh"]
