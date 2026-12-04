FROM php:8.3-cli
RUN apt-get update && apt-get install -y git unzip libzip-dev libpng-dev libjpeg-dev libfreetype6-dev libxml2-dev libsqlite3-dev && docker-php-ext-configure gd --with-freetype --with-jpeg && docker-php-ext-install pdo pdo_mysql pdo_sqlite zip gd dom xml && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction && cp .env.example .env && printf "\nDB_CONNECTION=sqlite\nAPP_URL=https://yachtserviceapp.onrender.com\nDB_DATABASE=/var/www/html/yacht_service\n" >> .env && touch /var/www/html/yacht_service && php artisan key:generate && php artisan config:clear && chmod -R 775 storage bootstrap/cache database /var/www/html/yacht_service
EXPOSE 10000
CMD php artisan migrate --force && php artisan db:seed --force && php artisan serve --host=0.0.0.0 --port=10000
