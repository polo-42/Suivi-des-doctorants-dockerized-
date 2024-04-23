#!/bin/bash

chown -R www-data:www-data /moodledata

sleep 10
php admin/cli/install.php  --wwwroot=http://localhost:8080 --dataroot=/moodledata --dbtype=mariadb --dbhost=db --dbname=moodle --dbuser=moodleuser --dbpass=moodlepassword --adminpass=adminCT-89 --adminemail=admin@mymail.com --fullname=suidoc --shortname=suidoc --non-interactive --agree-license
chown www-data:www-data config.php

exec "$@"