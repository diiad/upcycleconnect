FROM php:8.2-fpm-alpine
RUN apk add --no-cache nginx && docker-php-ext-install pdo_mysql
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-scripts --ignore-platform-req=ext-gd

COPY default.conf /etc/nginx/http.d/default.conf
COPY . .
COPY docker-entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh \
    && echo 'clear_env = no' >> /usr/local/etc/php-fpm.d/www.conf \
    && { echo 'upload_max_filesize = 8M'; echo 'post_max_size = 10M'; } > /usr/local/etc/php/conf.d/uploads.ini

EXPOSE 80
ENTRYPOINT ["/entrypoint.sh"]
