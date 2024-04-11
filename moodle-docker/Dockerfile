FROM php:8.1-apache

COPY ./moodle-latest-401.tgz .
RUN tar -xzf moodle-latest-401.tgz --strip-components=1 -C /var/www/html/
