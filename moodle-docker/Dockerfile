FROM alpine:latest AS builder

COPY ./moodle-latest-401.tgz .
RUN tar -xzf moodle-latest-401.tgz

FROM php:8.1-apache AS prod

COPY --chown=www-data --from=builder moodle/ /var/www/html

ADD --chmod=0755 https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN install-php-extensions gd intl zip mysqli redis

RUN mkdir /moodledata && chown www-data:www-data -R /moodledata

COPY ./php.ini /usr/local/etc/php/php.ini

COPY moodle-auto-installer.sh /usr/local/bin/moodle-auto-installer.sh
RUN chmod +x /usr/local/bin/moodle-auto-installer.sh

WORKDIR /var/www/html
ADD --chown=www-data ./study-tracker-plugin ./local/study_tracker
ADD --chown=www-data ./unige-theme ./theme/unige

EXPOSE 80
ENTRYPOINT ["moodle-auto-installer.sh"]
CMD apache2-foreground