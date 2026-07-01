@echo off
REM Test Script Runner for NLP & Diagnosis System - Windows
REM Usage: run-tests.bat

echo.
echo ╔═══════════════════════════════════════════════════════════════╗
echo ║    NLP ^& DIAGNOSIS SYSTEM - TEST SUITE RUNNER                  ║
echo ╚═══════════════════════════════════════════════════════════════╝
echo.

REM Check if artisan exists
if not exist "artisan" (
    echo ❌ Laravel not found. Make sure you're in the project root directory.
    exit /b 1
)

echo Running comprehensive NLP ^& Diagnosis tests...
echo.

REM Run the test
php artisan tinker < tests\manual_test_nlp_diagnosis.php

echo.
echo ✅ Test completed!
echo.
echo 📋 For detailed logs, check: storage\logs\laravel.log
echo 🌐 Start chatbot: php artisan serve
echo.
pause
