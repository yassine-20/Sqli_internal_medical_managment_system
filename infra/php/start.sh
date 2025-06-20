#!/bin/sh

# Démarrer le service cron en arrière-plan
service cron start

# Lancer php-fpm en avant-plan (pour que le container reste vivant)
php-fpm
