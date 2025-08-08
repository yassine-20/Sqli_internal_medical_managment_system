#!/bin/sh
cd /var/www/html

LOG_FILE="/var/log/archive_cron.log"
DATE=$(date "+%Y-%m-%d %H:%M:%S")

echo "[$DATE] --- Début archivage ---" >> "$LOG_FILE"

# Lancer l'archivage
APP_ENV=prod php bin/console app:logs:archive >> "$LOG_FILE" 2>&1

# Récupérer les fichiers archivés depuis le log (5 derniers)
ARCHIVED_FILES=$(grep "Archived:" "$LOG_FILE" | tail -n 5)

# Si des fichiers ont été archivés
if [ -n "$ARCHIVED_FILES" ]; then
    # Récupérer les variables d'environnement depuis le fichier .env
    export MAILER_DSN=$(grep '^MAILER_DSN=' .env | cut -d '=' -f2- | tr -d '\r')
    export LOGS_NOTIFICATION_EMAIL=$(grep '^LOGS_NOTIFICATION_EMAIL=' .env | cut -d '=' -f2- | tr -d '\r')

    SUBJECT="Archivage des logs Symfony terminé"

    # Formater la liste des fichiers archivés pour l'email
    FILES_LIST=$(echo "$ARCHIVED_FILES" | awk '{print $2 " -> " $4}' ORS='\n')

    # Envoyer le mail via la commande Symfony dédiée
    APP_ENV=prod php bin/console app:logs:send-report "$LOGS_NOTIFICATION_EMAIL" "$FILES_LIST" >> "$LOG_FILE" 2>&1

    echo "[$DATE] --- Email de notification envoyé ---" >> "$LOG_FILE"
else
    echo "[$DATE] --- Aucun fichier à archiver, pas d'email ---" >> "$LOG_FILE"
fi
