FROM php:8.2-apache

# pdo_mysql: connexió a MySQL amb PDO
# mod_rewrite + AllowOverride All: perquè funcionin els .htaccess (routing MVC)
RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && sed -ri '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf
