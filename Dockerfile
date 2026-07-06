# Stage 1: Build frontend assets
FROM node:18-alpine AS node_builder
WORKDIR /app
COPY . .
RUN npm install && npm run build

# Stage 2: Build PHP dependencies
FROM composer:2 AS php_builder
WORKDIR /app
COPY . .
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

# Stage 3: Final production image
FROM flyio/php:8.2-fpm-alpine
WORKDIR /var/www/html

# Copy built assets and dependencies from previous stages
COPY --from=node_builder /app/public /var/www/html/public
COPY --from=php_builder /app/vendor /var/www/html/vendor
COPY . .

# Fix ownership and permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Expose port for PHP-FPM
EXPOSE 9000

# Set entrypoint script
COPY start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

# Start server
CMD ["start.sh"]

