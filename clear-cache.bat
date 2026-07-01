@echo off
REM Script untuk clear semua cache Laravel

cd /d "%~dp0"

echo.
echo ====================================================
echo Membersihkan Cache Laravel
echo ====================================================
echo.

echo [1/4] Menjalankan: php artisan optimize:clear
php artisan optimize:clear
if %errorlevel% neq 0 (
    echo FAILED: optimize:clear
)
echo.

echo [2/4] Menjalankan: php artisan config:clear
php artisan config:clear
if %errorlevel% neq 0 (
    echo FAILED: config:clear
)
echo.

echo [3/4] Menjalankan: php artisan cache:clear
php artisan cache:clear
if %errorlevel% neq 0 (
    echo FAILED: cache:clear
)
echo.

echo [4/4] Menjalankan: php artisan view:clear
php artisan view:clear
if %errorlevel% neq 0 (
    echo FAILED: view:clear
)
echo.

echo ====================================================
echo Semua cache berhasil dibersihkan!
echo ====================================================
echo.
echo Tekan Enter untuk melanjutkan...
pause
