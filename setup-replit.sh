#!/bin/bash
# ═══════════════════════════════════════════════
# AlumniConnect - Setup Script untuk Replit
# ═══════════════════════════════════════════════
set -e

echo ""
echo "╔══════════════════════════════════════════╗"
echo "║   AlumniConnect - Replit Setup           ║"
echo "╚══════════════════════════════════════════╝"
echo ""

# 1. Install composer dependencies
echo "[1/6] Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

# 2. Setup .env
if [ ! -f .env ]; then
    echo "[2/6] Creating .env file..."
    cp .env.example .env
    php artisan key:generate
else
    echo "[2/6] .env already exists, skipping..."
fi

# 3. Update .env untuk Replit
echo "[3/6] Configuring for Replit..."
# Ganti APP_URL dengan URL Replit (otomatis dari environment)
if [ ! -z "$REPL_SLUG" ]; then
    REPLIT_URL="https://${REPL_SLUG}.${REPL_OWNER}.repl.co"
    sed -i "s|APP_URL=.*|APP_URL=${REPLIT_URL}|" .env
    echo "    APP_URL set to: ${REPLIT_URL}"
fi

# Set APP_ENV ke production
sed -i "s|APP_ENV=.*|APP_ENV=production|" .env
sed -i "s|APP_DEBUG=.*|APP_DEBUG=false|" .env

# 4. Setup database
echo "[4/6] Setting up database..."
php artisan migrate --force
php artisan db:seed --class=ProductionSeeder --force

# 5. Storage link
echo "[5/6] Creating storage link..."
php artisan storage:link

# 6. Cache config
echo "[6/6] Optimizing..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo ""
echo "╔══════════════════════════════════════════╗"
echo "║   Setup selesai! ✓                       ║"
echo "╠══════════════════════════════════════════╣"
echo "║  Admin Login:                            ║"
echo "║  Email    : admin@labschool.sch.id       ║"
echo "║  Password : Admin@2026!                  ║"
echo "╠══════════════════════════════════════════╣"
echo "║  ⚠  Ganti password setelah login!        ║"
echo "╚══════════════════════════════════════════╝"
echo ""
