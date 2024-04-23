#!/bin/bash

sleep 10
php admin/cli/install.php  --wwwroot=http://localhost:8080 --dataroot=/moodledata --dbtype=mariadb --dbhost=db --dbname=moodle --dbuser=moodleuser --dbpass=moodlepassword --skip-database --non-interactive --agree-license
chown www-data:www-data config.php

exec "$@"