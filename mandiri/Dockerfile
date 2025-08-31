# Dockerfile

# Use an official PHP image with Apache pre-installed.
FROM php:8.3-apache

# Set the working directory in the container.
WORKDIR /var/www/html

# 1. INSTALL COMMON PHP EXTENSIONS
# (You can customize this list based on your needs)
RUN apt-get update && apt-get install -y \
      libzip-dev \
      libpng-dev \
      zlib1g-dev \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install -j$(nproc) zip pdo pdo_mysql gd mysqli
 
# 2. COPY YOUR APPLICATION CODE
# This copies everything from your current directory into the container.
COPY . /var/www/html/

# 3. SET PERMISSIONS
# The Apache user (www-data) needs to own the files.
RUN chown -R www-data:www-data /var/www/html

# 4. CONFIGURE APACHE
# Enable Apache's mod_rewrite for friendly URLs (.htaccess files).
RUN a2enmod rewrite

# The default port exposed by the php:apache image is 80.
EXPOSE 80