FROM php:8.2-apache

# Install PDO MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Use default Apache document root: /var/www/html (repo root)

# Copy app
COPY . /var/www/html

# Permissions (optional for write-less app)
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

# Healthcheck
HEALTHCHECK --interval=30s --timeout=3s CMD curl -f http://localhost/ || exit 1


