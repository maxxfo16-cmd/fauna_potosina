FROM php:8.2-apache

# Extensiones requeridas por Exploradores de la Fauna Potosina
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libwebp-dev \
    libzip-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install pdo_mysql gd zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Configurar Apache para permitir .htaccess en toda la raíz del proyecto
RUN sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . /var/www/html/

# Permisos para subida de fotografías
RUN mkdir -p /var/www/html/public/uploads/fotografias \
    && chown -R www-data:www-data /var/www/html/public/uploads

EXPOSE 80 10000
CMD sh -c "sed -i 's/80/\${PORT:-80}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf && apache2-foreground"
