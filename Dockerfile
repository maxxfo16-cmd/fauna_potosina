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

# Script de arranque idempotente que adapta Apache al puerto dinámico de Railway/Render
RUN printf '#!/bin/bash\nset -e\nPORT="${PORT:-80}"\necho "Listen ${PORT}" > /etc/apache2/ports.conf\nsed -ri "s/<VirtualHost \\*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf\nexec apache2-foreground\n' > /usr/local/bin/start-apache.sh \
    && chmod +x /usr/local/bin/start-apache.sh

EXPOSE 80
CMD ["/usr/local/bin/start-apache.sh"]
