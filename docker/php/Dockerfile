FROM php:8.5-apache

ARG USER_UID=1000
ARG USER_GID=1000

# 2. Меняем USER_UID и USER_GID пользователя www-data на ваши
#    Если они не переданы, оставляем как есть (33).
RUN if [ -n "$USER_UID" ] && [ -n "$USER_GID" ]; then \
        usermod -u ${USER_UID} www-data && \
        groupmod -g ${USER_GID} www-data; \
    fi
# Установка необходимых расширений PHP
RUN docker-php-ext-install mysqli pdo_mysql && \
    docker-php-ext-enable mysqli pdo_mysql

# Включение mod_rewrite для Apache
RUN a2enmod rewrite

# Установка Composer
RUN curl -sS https://getcomposer.org/installer | php -- \
    --install-dir=/usr/local/bin --filename=composer

# Копирование php.ini (убедитесь, что файл существует)
COPY ./php.ini /usr/local/etc/php/conf.d/90-php.ini

# Создание директории для композера и установка прав
RUN mkdir -p /var/www/.composer && \
    chown -R www-data:www-data /var/www/.composer

# Копирование файлов проекта (если нужно)
# COPY . /var/www/html/

# Установка прав на директорию проекта
RUN chown -R www-data:www-data /var/www/html

# Рабочая директория
WORKDIR /var/www/html

USER www-data
# Открываем порт (Apache должен запускаться от root)
EXPOSE 80
