FROM composer:latest AS builder

WORKDIR /app

COPY composer.json ./
RUN composer install --no-dev --optimize-autoloader --no-scripts

FROM php:8.2-cli

WORKDIR /app

# Копируем зависимости из builder
COPY --from=builder /app/vendor ./vendor

# Копируем код
COPY index.php ./

EXPOSE 8082

CMD ["php", "-S", "0.0.0.0:8082", "index.php"]