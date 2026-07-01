# ===================================================
# Fixoria Service Laptop - Laragon PHP Setup (PowerShell)
# ===================================================

# Add Laragon PHP to PATH
$env:Path = "C:\laragon\bin\php\php-8.3.13-nts-Win32-vs16-x64;$env:Path"

# Navigate to script directory
Set-Location (Split-Path $MyInvocation.MyCommand.Path)

Write-Host ""
Write-Host "=========================================="
Write-Host "1. Clearing Laravel Cache..." -ForegroundColor Cyan
Write-Host "=========================================="
php artisan optimize:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear

Write-Host ""
Write-Host "=========================================="
Write-Host "2. Installing Dependencies..." -ForegroundColor Cyan
Write-Host "=========================================="
composer install --no-interaction --no-progress

Write-Host ""
Write-Host "=========================================="
Write-Host "3. Starting Laravel Server..." -ForegroundColor Cyan
Write-Host "=========================================="
Write-Host ""
Write-Host "✅ Starting on http://localhost:8000" -ForegroundColor Green
Write-Host ""
php artisan serve
