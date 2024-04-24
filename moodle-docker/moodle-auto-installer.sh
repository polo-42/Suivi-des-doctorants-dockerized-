#!/bin/bash

attempts=0

while [ $attempts -lt 10 ]
do

    php admin/cli/install.php  --wwwroot=http://localhost:8080 --dataroot=/moodledata --dbtype=mariadb --dbhost=db --dbname=moodle --dbuser=moodleuser --dbpass=moodlepassword --skip-database --non-interactive --agree-license

    if [ $? -eq 0 ]; then
        break
    else
        attempts=$((attempts+1))
        if [ $attempts -lt 10 ]; then
            echo "L'installation a échoué. Tentative $attempts/10"
            sleep 10
        else
            echo "L'installation a échoué après 10 tentatives"
            exit 1
        fi
    fi
done 

chown www-data:www-data config.php

exec "$@"