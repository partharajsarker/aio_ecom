#!/bin/bash

# Laravel Multivendor Shop Setup Script
# This script sets up the Laravel multivendor e-commerce application

set -e  # Exit on any error

echo "🚀 Setting up Laravel Multivendor Shop..."
echo "========================================="

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "❌ PHP is not installed. Please install PHP 8.2 or higher."
    exit 1
fi

# Check if Composer is installed
if ! command -v composer &> /dev/null; then
    echo "❌ Composer is not installed. Please install Composer first."
    exit 1
fi

# Check if Node.js is installed
if ! command -v node &> /dev/null; then
    echo "❌ Node.js is not installed. Please install Node.js first."
    exit 1
fi

echo "✅ Dependencies check passed"

# Install PHP dependencies
echo "📦 Installing PHP dependencies..."
composer install --prefer-dist --no-dev

# Copy environment file
echo "⚙️ Setting up environment configuration..."
if [ ! -f .env ]; then
    cp .env.example .env
    echo "✅ Environment file created"
else
    echo "⚠️ Environment file already exists"
fi

# Generate application key
echo "🔑 Generating application key..."
php artisan key:generate

# Create storage link
echo "🔗 Creating storage symlink..."
php artisan storage:link

# Install Node.js dependencies
echo "📦 Installing Node.js dependencies..."
npm install

# Build frontend assets
echo "🏗️ Building frontend assets..."
npm run build

# Create queue jobs table
echo "📊 Setting up queue system..."
php artisan queue:table
php artisan queue:failed-table

echo ""
echo "🎉 Setup completed successfully!"
echo ""
echo "📋 Next steps:"
echo "1. Configure your database credentials in .env file:"
echo "   - DB_DATABASE=multivendor_shop"
echo "   - DB_USERNAME=mv_user"
echo "   - DB_PASSWORD=ChangeMeStrongPassword!"
echo ""
echo "2. Create the database using the provided SQL:"
echo "   mysql -u root -p < db_init.sql"
echo ""
echo "3. Run database migrations and seeders:"
echo "   php artisan migrate --seed"
echo ""
echo "4. Start the development server:"
echo "   php artisan serve"
echo ""
echo "5. (Optional) Start the queue worker:"
echo "   php artisan queue:work"
echo ""
echo "🌐 Default admin credentials:"
echo "   Email: admin@example.com"
echo "   Password: password"
echo ""
echo "🏪 Default vendor credentials:"
echo "   Email: vendor1@example.com"
echo "   Password: password"
echo ""
echo "📚 For more information, see README.md"