#!/bin/sh
set -e

ln -sf /var/www/storage/app/public /var/www/public/storage

php-fpm
