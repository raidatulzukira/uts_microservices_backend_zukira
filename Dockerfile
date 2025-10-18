# Menggunakan image resmi PHP yang sudah termasuk server Apache
FROM php:8.2-apache

# Install ekstensi PHP yang dibutuhkan untuk koneksi ke MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql