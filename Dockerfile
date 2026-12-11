FROM php:8.4-cli
RUN apt-get update && apt-get install -y --no-install-recommends libonig-dev libpng-dev \
    && docker-php-ext-install pdo_mysql mbstring gd \
    && rm -rf /var/lib/apt/lists/*
WORKDIR /app
COPY public/ public/
RUN mkdir /app/storage && chown www-data:www-data /app/storage
USER www-data
EXPOSE 8000
CMD ["php", "-d", "upload_max_filesize=5M", "-d", "post_max_size=6M", "-S", "0.0.0.0:8000", "-t", "public"]
