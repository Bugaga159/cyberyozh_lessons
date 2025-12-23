# Базовый образ с Apache и PHP 7.4
FROM php:7.4-apache

# Устанавливаем необходимые пакеты (если нужны дополнительные расширения, их можно добавить)
# RUN docker-php-ext-install mysqli pdo pdo_mysql && a2enmod rewrite

# Копируем наш index.php в директорию веб‑сервера
COPY index.php /var/www/html/

# Устанавливаем права (необязательно, но рекомендуется)
RUN chown -R www-data:www-data /var/www/html && chmod -R 755 /var/www/html

# Открываем порт 80 внутри контейнера (Docker‑команда -p будет пробрасывать его наружу)
EXPOSE 80

# По умолчанию Apache уже запущен в базовом образе, поэтому CMD не меняем
