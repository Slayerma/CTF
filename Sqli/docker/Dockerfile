FROM php:7.4-apache

# Install MariaDB and PHP extensions
RUN apt-get update && \
    apt-get install -y mariadb-server mariadb-client && \
    docker-php-ext-install mysqli && \
    apt-get clean

# --- VULNERABILITY CONFIGURATION (FIXED) ---
# We write to a specific override file to ensure MariaDB picks it up.
# 1. Allow LOAD_FILE() to read from anywhere
# 2. Bind MySQL to localhost
RUN echo '[mysqld]\nsecure_file_priv=""\nbind-address=127.0.0.1' > /etc/mysql/mariadb.conf.d/99-pwn.cnf

# Setup Directory Structure
WORKDIR /var/www/html

# Copy Application Source
COPY src/ /var/www/html/

# Copy Database Init and Startup Script
COPY init.sql /tmp/init.sql
COPY start.sh /usr/local/bin/start.sh

# Permissions (AGGRESSIVE FIX):
# We make the web directory world-readable (777) to ensure 
# the database user can definitely read the config file.
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 777 /var/www/html && \
    chmod +x /usr/local/bin/start.sh

# Expose Web Port
EXPOSE 80

# Entrypoint
CMD ["/usr/local/bin/start.sh"]