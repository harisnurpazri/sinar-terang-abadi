@echo off
echo ========================================
echo Starting Production Server
echo ========================================
echo.

REM Build assets untuk production
echo Building assets for production...
call npm run build

if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Gagal build assets
    pause
    exit /b 1
)

echo.
echo Starting Laravel server...
echo.
echo Website akan tersedia di:
echo - Public: http://localhost:8000
echo - Admin: http://localhost:8000/admin/login
echo.
echo Tekan Ctrl+C untuk stop server
echo.

php artisan serve

