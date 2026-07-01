@echo off
REM ==========================================
REM SISTEM PAKAR SETUP SCRIPT (Windows)
REM ==========================================

echo.
echo ==========================================
echo SETUP SISTEM PAKAR DIAGNOSA LAPTOP
echo ==========================================
echo.

REM Check if composer is installed
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Composer tidak ditemukan!
    echo Silakan install Composer dari https://getcomposer.org
    pause
    exit /b 1
)

REM Install dependencies
echo [1/4] Installing composer dependencies...
call composer install
if %errorlevel% neq 0 (
    echo ERROR: Gagal install dependencies!
    pause
    exit /b 1
)
echo.

REM Generate key
echo [2/4] Generating application key...
call php artisan key:generate
if %errorlevel% neq 0 (
    echo ERROR: Gagal generate key!
    pause
    exit /b 1
)
echo.

REM Create database
echo [3/4] Creating database...
echo Please make sure MySQL server is running!
echo You can create the database manually:
echo.
echo CREATE DATABASE sistem_pakar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
echo.
pause

REM Run migrations
echo [4/4] Running migrations...
call php artisan migrate --force
if %errorlevel% neq 0 (
    echo ERROR: Gagal run migrations!
    pause
    exit /b 1
)
echo.

REM Seed database
echo Seeding database...
call php artisan db:seed
if %errorlevel% neq 0 (
    echo ERROR: Gagal seed database!
    pause
    exit /b 1
)
echo.

echo ==========================================
echo SUCCESS! SETUP COMPLETED!
echo ==========================================
echo.
echo To start the development server, run:
echo   php artisan serve
echo.
echo OR use built-in PHP server:
echo   php -S localhost:8000 -t public
echo.
echo Then open http://localhost:8000 in your browser
echo.
echo Admin Login:
echo   Email: admin@gmail.com
echo   Password: password
echo.
echo User Login:
echo   Email: user@gmail.com
echo   Password: password
echo.
pause
