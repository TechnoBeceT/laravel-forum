FROM php:7.4-fpm-alpine

# Download IonCube Loader and PHP-Redis
ADD     http://downloads3.ioncube.com/loader_downloads/ioncube_loaders_lin_x86-64.tar.gz /tmp/
ADD     https://github.com/phpredis/phpredis/archive/5.3.2.tar.gz /tmp/

# Install System Dependencies and PHP Extensions
RUN     set -x                           && \
        \
        apk update                       && \
        \
        apk upgrade                      && \
        \
        docker-php-source extract        && \
        \
        apk add --no-cache                  \
            --virtual .build-dependencies   \
                $PHPIZE_DEPS                \
                cyrus-sasl-dev              \
                git                         \
                autoconf                    \
                g++                         \
                libtool                     \
                make                        \
                libgcrypt                   \
                pcre-dev                 && \
        \
        apk add --no-cache                  \
            tini                            \
            libintl                         \
            icu                             \
            icu-dev                         \
            libxml2-dev                     \
            postgresql-dev                  \
            freetype-dev                    \
            libjpeg-turbo-dev               \
            libpng-dev                      \
            gmp                             \
            gmp-dev                         \
            libmemcached-dev                \
            imagemagick-dev                 \
            libzip-dev                       \
            zlib-dev                        \
            libssh2-dev                     \
            libwebp-dev                     \
            libxpm-dev                      \
            libvpx-dev                      \
            libxslt-dev                     \
            bzip2-dev						\
            nodejs                          \
            npm                             \
            libmcrypt-dev                && \
        tar xfz /tmp/5.3.2.tar.gz   && \
        \
        mv phpredis-5.3.2 /usr/src/php/ext/redis    && \
        \
        git clone https://github.com/php-memcached-dev/php-memcached.git /usr/src/php/ext/memcached/    && \
        \
        docker-php-ext-configure memcached      &&  \
        \
        docker-php-ext-configure exif           && \
        \
        docker-php-ext-configure gd             \
            --with-freetype=/usr/include/       \
            --with-xpm=/usr/include/            \
            --with-webp=/usr/include/           \
            --with-jpeg=/usr/include/       &&  \
        \
        docker-php-ext-install -j"$(getconf _NPROCESSORS_ONLN)" \
            intl                                                \
            bcmath                                              \
            xsl                                                 \
            zip                                                 \
            soap                                                \
            mysqli                                              \
            pdo                                                 \
            pdo_mysql                                           \
            pdo_pgsql                                           \
            gmp                                                 \
            redis                                               \
            iconv                                               \
            bz2													\
            gd                                                  \
            memcached                                       &&  \
        \
        tar -xvzf                                                       \
            /tmp/ioncube_loaders_lin_x86-64.tar.gz                      \
            -C /tmp/                                                &&  \
        \
        mkdir -p /usr/local/php/ext/ioncube                         &&  \
        \
        cp -a /tmp/ioncube/ioncube_loader_lin_7.4.so      \
            /usr/local/php/ext/ioncube/ioncube_loader.so            &&  \
        \
        docker-php-ext-configure opcache --enable-opcache           &&  \
        \
        docker-php-ext-install opcache                              &&  \
        \
        docker-php-ext-install exif                                 &&  \
        \
        pecl install                                                    \
            apcu imagick                                            &&  \
        \
        docker-php-ext-enable                                           \
            apcu imagick                                            &&  \
        \
        apk del .build-dependencies                                 &&  \
        \
        docker-php-source delete                                    &&  \
        \
        apk add --update supervisor 								&&  \
        \
        mkdir -p /var/log/supervisor



#SSH Installation
RUN apk --update add --no-cache openssh bash \
  && sed -i s/#PermitRootLogin.*/PermitRootLogin\ yes/ /etc/ssh/sshd_config \
  && echo "root:root" | chpasswd \
  && rm -rf /var/cache/apk/* \
  && sed -ie 's/#Port 22/Port 22/g' /etc/ssh/sshd_config \
  && sed -ri 's/#HostKey \/etc\/ssh\/ssh_host_key/HostKey \/etc\/ssh\/ssh_host_key/g' /etc/ssh/sshd_config \
  && sed -ir 's/#HostKey \/etc\/ssh\/ssh_host_rsa_key/HostKey \/etc\/ssh\/ssh_host_rsa_key/g' /etc/ssh/sshd_config \
  && sed -ir 's/#HostKey \/etc\/ssh\/ssh_host_dsa_key/HostKey \/etc\/ssh\/ssh_host_dsa_key/g' /etc/ssh/sshd_config \
  && sed -ir 's/#HostKey \/etc\/ssh\/ssh_host_ecdsa_key/HostKey \/etc\/ssh\/ssh_host_ecdsa_key/g' /etc/ssh/sshd_config \
  && sed -ir 's/#HostKey \/etc\/ssh\/ssh_host_ed25519_key/HostKey \/etc\/ssh\/ssh_host_ed25519_key/g' /etc/ssh/sshd_config \
  && /usr/bin/ssh-keygen -A \
  && ssh-keygen -t rsa -b 4096 -f  /etc/ssh/ssh_host_key \
  && rm -rf /tmp/* /var/cache/apk/*

# Copy Required Files
COPY . /tmp/docker

RUN ln -s /tmp/docker/

# Set Recommended PHP.ini Settings
# https://secure.php.net/manual/en/opcache.installation.php
# https://secure.php.net/manual/en/apcu.configuration.php
RUN mv /tmp/docker/docker-compose/conf.d/05-apcu-recommended.ini /usr/local/etc/php/conf.d/05-apcu-recommended.ini && \
	mv /tmp/docker/docker-compose/conf.d/05-opcache-recommended.ini /usr/local/etc/php/conf.d/05-opcache-recommended.ini && \
	mv /tmp/docker/docker-compose/conf.d/05-security-recommended.ini /usr/local/etc/php/conf.d/05-security-recommended.ini

# Set Supervisord Workers
ADD docker-compose/supervisord.conf /etc/supervisor/conf.d/
ADD docker-compose/supervisord.conf /etc/

# Get Latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Create System User to Run Composer amd Artisan Commands
RUN mkdir -p /root/.composer
# Setup Bash
ADD docker-compose/.bash_aliases /root/

#Clean Copied Folder
RUN rm -rf /tmp/docker

RUN chown -R www-data:www-data /var/www

# Set working Directory
WORKDIR /var/www/

# Start Supervisord
CMD ["supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
