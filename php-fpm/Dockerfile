FROM php:8.2.17-fpm

ARG UID=${UID:-1000}
ARG GID=${UID:-1000}
ARG USER_DOCKER=${USER_DOCKER:-development}

WORKDIR /var/www/html

RUN apt-get update && apt-get install -y \
    git curl libpng-dev libonig-dev libxml2-dev zip unzip openssh-server \
 && apt-get clean && rm -rf /var/lib/apt/lists/* \
 && mkdir -p /var/run/sshd

RUN docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd

COPY php-fpm/php-custom.ini /usr/local/etc/php/conf.d/

RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY --from=composer:2.6.5 /usr/bin/composer /usr/bin/composer
COPY --from=node:18.16.0 /usr/local/bin /usr/local/bin
COPY --from=node:18.16.0 /usr/local/lib/node_modules /usr/local/lib/node_modules

RUN addgroup --uid ${UID} --gid ${GID} --system ${USER_DOCKER} \
 && adduser --ingroup ${USER_DOCKER} --system --disabled-password --shell /bin/sh --home /home/${USER_DOCKER} --uid ${UID} ${USER_DOCKER}

RUN sed -i "s/user = www-data/user = ${USER_DOCKER}/g" /usr/local/etc/php-fpm.d/www.conf \
 && sed -i "s/group = www-data/group = ${USER_DOCKER}/g" /usr/local/etc/php-fpm.d/www.conf

RUN echo "php_admin_flag[log_errors] = on" >> /usr/local/etc/php-fpm.d/www.conf

# user untuk ssh
RUN useradd -ms /bin/bash jenkins_ssh \
 && mkdir -p /home/jenkins_ssh/.ssh \
 && chmod 700 /home/jenkins_ssh/.ssh

COPY ./linux/keys/id_rsa.pub /home/jenkins_ssh/.ssh/authorized_keys

RUN chmod 600 /home/jenkins_ssh/.ssh/authorized_keys \
    && chown -R jenkins_ssh:jenkins_ssh /home/jenkins_ssh/.ssh

RUN sed -i 's/^#PasswordAuthentication yes/PasswordAuthentication no/' /etc/ssh/sshd_config \
    && sed -i 's/^PasswordAuthentication yes/PasswordAuthentication no/' /etc/ssh/sshd_config \
    && echo "PermitRootLogin prohibit-password" >> /etc/ssh/sshd_config \
    && echo "PubkeyAuthentication yes" >> /etc/ssh/sshd_config

EXPOSE 9000 22

CMD service ssh start && php-fpm
