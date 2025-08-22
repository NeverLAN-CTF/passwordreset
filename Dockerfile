FROM php:8.2-apache

# Install MySQL extension for PHP and MySQL client
RUN docker-php-ext-install mysqli && \
    apt-get update && \
    apt-get install -y default-mysql-client && \
    rm -rf /var/lib/apt/lists/*

# Add metadata
LABEL maintainer="Preston Pace <preston@neverlanctf.org>"
LABEL description="Password Reset CTF Challenge"
LABEL version="1.0.0"

# Copy web files
COPY web/ /var/www/html/

# Expose port 80
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]
