FROM php:7.4-fpm

WORKDIR /app

ARG USERNAME=cot
ARG USERID=1000
ARG USERGROUPNAME=cot
ARG USERGROUPID=1000

#ARG SSH_PRIVATE_KEY
#ARG SSH_PRIVATE_KEY_FILE=id_rsa

RUN groupadd -g $USERGROUPID -o $USERGROUPNAME &&\
    useradd -m -u $USERID -g $USERGROUPID -o -s /bin/bash $USERNAME &&\
    usermod -aG sudo $USERNAME
    #mkdir -p /home/$USERNAME/.ssh &&\
    #echo "${SSH_PRIVATE_KEY}" > /home/$USERNAME/.ssh/$SSH_PRIVATE_KEY_FILE &&\
    #chmod 400 /home/$USERNAME/.ssh/$SSH_PRIVATE_KEY_FILE &&\
    #ssh-keyscan -t rsa gitlab.com >> /home/$USERNAME/.ssh/known_hosts &&\
    #ssh-keyscan -t rsa gitlab.develit.se >> /home/$USERNAME/.ssh/known_hosts &&\
    #ssh-keyscan -t rsa github.com >> /home/$USERNAME/.ssh/known_hosts &&\
    #chown $USERNAME:$USERGORUPNAME -R /home/$USERNAME/.ssh

RUN apt-get update &&\
    apt-get install -y libzip-dev &&\
    apt-get install -y gnupg2 &&\
    apt-get install -y libpng-dev libfreetype6-dev libjpeg62-turbo-dev &&\
    apt-get install -y --no-install-recommends supervisor &&\
    apt-get install -y default-mysql-client &&\
    curl -fsSL https://deb.nodesource.com/setup_18.x | bash - &&\
    apt-get install -y nodejs=18.17.1-1nodesource1


RUN mkdir /run/supervisor/ &&\
    chown -R $USERID:$USERGROUPID /run/supervisor/
COPY /supervisor/supervisord.conf /etc/supervisor/supervisord.conf

RUN chgrp -R $USERGROUPNAME /var/log &&\
    chmod -R g+w /var/log


RUN docker-php-ext-install zip &&\
    docker-php-ext-install pdo_mysql &&\
    docker-php-ext-install exif &&\
    docker-php-ext-configure gd --with-freetype --with-jpeg &&\
    docker-php-ext-install -j$(nproc) gd &&\
    pecl install redis && docker-php-ext-enable redis

COPY ./php/xdebug.ini /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini
RUN pecl install xdebug-3.1.0 && docker-php-ext-enable xdebug

COPY ./php/conf.d/custom.ini /usr/local/etc/php/conf.d/custom.ini

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/supervisord.conf"]
