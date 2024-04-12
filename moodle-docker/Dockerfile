FROM alpine:latest AS builder

COPY ./moodle-latest-401.tgz .
RUN tar -xzf moodle-latest-401.tgz


FROM php:8.1-apache AS prod

COPY --from=builder moodle/ /var/www/html
