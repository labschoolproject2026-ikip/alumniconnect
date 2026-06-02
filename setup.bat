@echo off
echo ============================================
echo  AlumniConnect - Setup XAMPP
echo ============================================

echo [1/6] Installing dependencies...
composer install

echo [2/6] Copying environment file...
copy .env.example .env

echo [3/6] Generating app key...
php artisan key:generate

echo [4/6] Creating storage folders...
if not exist "storage\framework\views" mkdir "storage\framework\views"
if not exist "storage\framework\cache\data" mkdir "storage\framework\cache\data"
if not exist "storage\framework\sessions" mkdir "storage\framework\sessions"
if not exist "storage\logs" mkdir "storage\logs"
if not exist "bootstrap\cache" mkdir "bootstrap\cache"

echo [5/6] Running migrations and seeders...
php artisan migrate:fresh --seed

echo [6/6] Creating storage link...
php artisan storage:link

echo ============================================
echo  Setup selesai! Jalankan: php artisan serve
echo ============================================
pause
