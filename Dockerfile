# Le site : PHP avec le serveur web Apache
FROM php:8.3-apache

# Le module qui permet à PHP de parler à MySQL
RUN docker-php-ext-install pdo_mysql

# On copie seulement ce qui est utile au site
COPY index.php ./
COPY controllers/ controllers/
COPY models/ models/
COPY views/ views/

# Sécurité : le site ne tourne pas en root
USER www-data
