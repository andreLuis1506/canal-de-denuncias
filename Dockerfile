FROM php:8.5-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo pdo_mysql

# Composer dentro do container (multi-stage copy da imagem oficial),
# para rodar "composer install" e os scripts (composer migrate) no mesmo PHP da app.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
# No container o processo roda como root; isso só silencia o aviso
# "Do not run Composer as root" (recomendação da própria imagem oficial).
ENV COMPOSER_ALLOW_SUPERUSER=1

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Front Controller: toda URL que não for um arquivo real cai no public/index.php.
COPY docker/apache/front-controller.conf /etc/apache2/conf-available/front-controller.conf
RUN a2enconf front-controller

WORKDIR /var/www/html

# O script fica FORA de /var/www/html porque essa pasta é sobrescrita pelo
# volume do docker-compose. Alterou o script? Precisa de "--build".
COPY docker/entrypoint.sh /usr/local/bin/app-entrypoint
RUN chmod +x /usr/local/bin/app-entrypoint

ENTRYPOINT ["app-entrypoint"]
# Ao redefinir ENTRYPOINT, o Docker descarta o CMD herdado da imagem base,
# então declaramos de novo o mesmo CMD da imagem php:apache.
CMD ["apache2-foreground"]
