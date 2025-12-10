#!/bin/bash
set -e

echo "🔨 Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader

echo "📦 Installing Node dependencies..."
npm install

echo "🏗️ Building frontend assets..."
npm run build

echo "🔑 Generating application key..."
php artisan key:generate --force

echo "⚙️ Caching Laravel configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "💾 Running database migrations..."
php artisan migrate --force

echo "🚀 Optimizing Laravel..."
php artisan optimize

echo "✅ Build completed successfully!"
