FROM alpine:latest AS builder

COPY ./moodle-latest-401.tgz .
RUN tar -xzf moodle-latest-401.tgz


FROM php:8.1-apache AS prod

COPY --from=builder moodle/ /var/www/html

RUN mkdir /moodledata && chown www-data:www-data -R /moodledata
RUN mv /usr/local/etc/php/php.ini-production /usr/local/etc/php/php.ini

COPY chown-moodledata.sh /usr/local/bin/chown-moodledata.sh
RUN chmod +x /usr/local/bin/chown-moodledata.sh
ENTRYPOINT ["chown-moodledata.sh"]

EXPOSE 80
CMD apache2-foreground