#!/usr/bin/env bash

# SISTEM PAKAR SETUP SCRIPT
# Sistem Pakar Diagnosa Kerusakan Laptop Menggunakan Metode Backward Chaining

echo "========================================"
echo "SETUP SISTEM PAKAR DIAGNOSA LAPTOP"
echo "========================================"
echo ""

# Check PHP version
echo "Checking PHP version..."
php -v
echo ""

# Install dependencies
echo "Installing composer dependencies..."
composer install
echo ""

# Generate key
echo "Generating application key..."
php artisan key:generate
echo ""

# Create database
echo "Creating database..."
if ! command -v mysql &> /dev/null; then
    echo "MySQL not found. Please create database manually:"
    echo "CREATE DATABASE sistem_pakar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
else
    mysql -u root -e "CREATE DATABASE IF NOT EXISTS sistem_pakar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    echo "Database created successfully!"
fi
echo ""

# Run migrations
echo "Running migrations..."
php artisan migrate --force
echo ""

# Run seeders
echo "Seeding database..."
php artisan db:seed
echo ""

echo "========================================"
echo "✅ SETUP COMPLETED!"
echo "========================================"
echo ""
echo "To start the development server, run:"
echo "  php artisan serve"
echo ""
echo "Admin Login:"
echo "  Email: admin@gmail.com"
echo "  Password: password"
echo ""
echo "User Login:"
echo "  Email: user@gmail.com"
echo "  Password: password"
echo ""
