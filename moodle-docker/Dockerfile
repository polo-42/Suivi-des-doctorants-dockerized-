FROM alpine:latest AS builder

COPY ./moodle-latest-401.tgz .
RUN tar -xzf moodle-latest-401.tgz

FROM php:8.1-apache AS prod

COPY --from=builder moodle/ /var/www/html


ADD --chmod=0755 https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN install-php-extensions gd intl zip mysqli

RUN mkdir /moodledata && chown www-data:www-data -R /moodledata

COPY chown-moodledata.sh /usr/local/bin/chown-moodledata.sh
RUN chmod +x /usr/local/bin/chown-moodledata.sh
ENTRYPOINT ["chown-moodledata.sh"]

COPY ./config.php /var/www/html/config.php
COPY ./php.ini /usr/local/etc/php/php.ini

EXPOSE 80
CMD apache2-foreground