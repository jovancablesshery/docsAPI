FROM nginx:1.21

# Accept args
ARG UID=${UID:-1000}
ARG GID=${UID:-1000}
ARG USER_DOCKER=${USER_DOCKER:-development}

# Set ENV
ENV UID=${UID}
ENV GID=${GID}
ENV USER_DOCKER=${USER_DOCKER}

# Create group and user
RUN addgroup --system --gid ${GID} ${USER_DOCKER} \
    && adduser --system --uid ${UID} --gid ${GID} --shell /bin/sh --home /home/${USER_DOCKER} ${USER_DOCKER}

# Ubah user Nginx
RUN sed -i "s/user  nginx/user  ${USER_DOCKER}/g" /etc/nginx/nginx.conf

# Copy config
ADD ./conf/default.conf /etc/nginx/conf.d/

# Buat folder web
RUN mkdir -p /var/www/html && chown -R ${USER_DOCKER}:${USER_DOCKER} /var/www/html

EXPOSE 8030

CMD ["nginx", "-g", "daemon off;"]
