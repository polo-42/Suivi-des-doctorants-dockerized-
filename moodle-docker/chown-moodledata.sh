#!/bin/bash

chown -R www-data:www-data /moodledata

exec "$@"