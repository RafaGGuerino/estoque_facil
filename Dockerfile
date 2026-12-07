# Imagem da aplicação: PHP 8.3 + Apache + driver PDO do PostgreSQL.
# É a mesma imagem usada localmente (docker compose) e no deploy na Vercel,
# que detecta este Dockerfile na raiz e publica o projeto como container.
FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# mod_rewrite envia todas as rotas para public/index.php (front controller).
RUN a2enmod rewrite headers

# A porta vem da variável PORT (padrão 80, o mesmo que a Vercel usa).
ENV PORT=80
RUN echo 'Listen ${PORT}' > /etc/apache2/ports.conf \
    && echo 'ServerName localhost' > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-app.ini

WORKDIR /var/www/html
COPY . .

EXPOSE 80
