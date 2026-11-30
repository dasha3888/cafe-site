FROM php:8.3-apache

RUN docker-php-ext-install pdo pdo_mysql mysqli
RUN a2enmod rewrite
RUN a2enmod deflate

RUN echo "display_errors = On" >> /usr/local/etc/php/conf.d/docker-php-ext-error.ini \
    && echo "error_reporting = E_ALL" >> /usr/local/etc/php/conf.d/docker-php-ext-error.ini

COPY src/ /var/www/html/

# Настройка для Каталога услуг
RUN echo "<VirtualHost *:80>\n\
    ServerName uslugi.local\n\
    DocumentRoot /var/www/src-uslugi\n\
    <Directory /var/www/src-uslugi>\n\
        AllowOverride All\n\
        Require all granted\n\
    </Directory>\n\
</VirtualHost>" > /etc/apache2/sites-available/uslugi.conf

RUN a2ensite uslugi.conf

# Настройка для Сайта кафе
RUN echo "<VirtualHost *:80>\n\
    ServerName cafe.local\n\
    DocumentRoot /var/www/src-cafe\n\
    <Directory /var/www/src-cafe>\n\
        AllowOverride All\n\
        ErrorDocument 404 /404.php\n\
        Require all granted\n\
    </Directory>\n\
</VirtualHost>" > /etc/apache2/sites-available/cafe.conf

RUN a2ensite cafe.conf

RUN a2dissite 000-default.conf