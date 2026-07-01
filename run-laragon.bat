@echo off
REM ===================================================
REM Fixoria Service Laptop - Laragon PHP Setup
REM ===================================================

REM Set PHP Path for Laragon
set PATH=C:\laragon\bin\php\php-8.3.13-nts-Win32-vs16-x64;%PATH%

REM Navigate to project
cd /d "%~dp0"

REM Clear Cache
echo.
echo ==========================================
echo 1. Clearing Laravel Cache...
echo ==========================================
php artisan optimize:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo.
echo ==========================================
echo 2. Installing Dependencies...
echo ==========================================
composer install --no-interaction --no-progress

echo.
echo ==========================================
echo 3. Starting Laravel Server...
echo ==========================================
echo.
echo ✅ Starting on http://localhost:8000
echo.
php artisan serve
