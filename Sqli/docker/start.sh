#!/bin/bash

echo "[*] Starting MariaDB..."
service mariadb start

# Wait for MariaDB to wake up
while ! mysqladmin ping --silent; do
    sleep 1
done

echo "[*] Initializing Database..."
mysql < /tmp/init.sql

echo "[*] Database Ready."

echo "[*] Starting Apache..."
apache2-foreground