FROM php:7.4-apache

COPY . /var/www/html

ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/

RUN apt-get update && apt-get upgrade -y \
&& apt-get install -y wget \
&& apt-get install -y unzip \
&& chmod +x /usr/local/bin/install-php-extensions \
&& install-php-extensions gd xdebug xmlrpc soap zip intl mysqli \
&& chmod 777 /var/www/moodledata && chmod 777 -R /var/www/html
