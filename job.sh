#!/bin/bash

# Emplacement PHP sur Synology (valeur 99 % des NAS)
PHP_BIN="/usr/local/bin/php74"

# Emplacement de ton script PHP
SCRIPT="/volume1/web/cse-enrol/cron_j7.php"

# Exécution du script avec logs
$PHP_BIN $SCRIPT >> /volume1/web/cse-enrol/cron.log 2>&1
