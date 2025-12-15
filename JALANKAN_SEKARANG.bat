@echo off
title Sinarterang Abadi - Server
color 0A
echo.
echo ========================================
echo   SINARTERANG ABADI - WEB SERVER
echo ========================================
echo.

REM Cek apakah sudah di folder project
if not exist "artisan" (
    echo ERROR: File artisan tidak ditemukan!
    echo Pastikan Anda berada di folder project-material
    echo.
    pause
    exit /b 1
)

REM Cek apakah .env ada
if not exist ".env" (
    echo ERROR: File .env tidak ditemukan!
    echo Jalankan: copy .env.example .env
    echo Lalu: php artisan key:generate
    echo.
    pause
    exit /b 1
)

REM Cek apakah manifest.json ada
if not exist "public\build\manifest.json" (
    echo Assets belum di-build, building now...
    echo.
    call npm run build
    echo.
)

REM Cek apakah database sudah di-migrate
echo Checking database...
php artisan migrate:status >nul 2>&1
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo WARNING: Database mungkin belum di-setup
    echo Jalankan: quick-setup.bat terlebih dahulu
    echo.
    pause
)

echo.
echo ========================================
echo   MENJALANKAN SERVER...
echo ========================================
echo.
echo Website akan tersedia di:
echo   - Public: http://localhost:8000
echo   - Admin:  http://localhost:8000/admin/login
echo.
echo Kredensial Admin:
echo   Email: admin@sinarterangabadi.co.id
echo   Password: password123
echo.
echo Tekan Ctrl+C untuk stop server
echo.
echo ========================================
echo.

REM Jalankan server
php artisan serve









