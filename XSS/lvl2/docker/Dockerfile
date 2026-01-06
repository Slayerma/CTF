FROM php:8.2-apache

# Environment Configuration (Secrets via ENV, not hardcoded)
ENV FLAG="FLAG{d3f4ult_fl4g_ch4ng3_m3}"
ENV DIFFICULTY="medium"

# Enable Apache modules for realistic environment
RUN a2enmod headers rewrite

# Security headers configuration
RUN echo '<IfModule mod_headers.c>\n\
    Header set X-Content-Type-Options "nosniff"\n\
    Header set X-Frame-Options "SAMEORIGIN"\n\
</IfModule>' > /etc/apache2/conf-available/security-headers.conf \
    && a2enconf security-headers

# Copy application files
COPY src/ /var/www/html/

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Health check
HEALTHCHECK --interval=30s --timeout=3s \
    CMD curl -f http://localhost/ || exit 1

EXPOSE 80

CMD ["apache2-foreground"]