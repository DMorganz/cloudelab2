FROM php:8.2.cli

RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql

#ahora copiamos el contenido de mi app a la carpeta del contenedor
COPY . /usr/src/myapp

#exponer el puerto 80
EXPOSE 80

