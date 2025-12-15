@echo off
echo ========================================
echo Setup Database - Sinarterang Abadi
echo ========================================
echo.

REM Cek apakah MySQL tersedia
where mysql >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: MySQL tidak ditemukan di PATH
    echo Pastikan MySQL sudah terinstall dan ada di PATH
    pause
    exit /b 1
)

echo Masukkan informasi MySQL:
echo.
set /p DB_USER="Username MySQL (default: root): "
if "%DB_USER%"=="" set DB_USER=root

set /p DB_PASS="Password MySQL (kosongkan jika tidak ada): "

set /p DB_NAME="Nama Database (default: sinarterangabadi): "
if "%DB_NAME%"=="" set DB_NAME=sinarterangabadi

echo.
echo Membuat database %DB_NAME%...

if "%DB_PASS%"=="" (
    mysql -u %DB_USER% -e "CREATE DATABASE IF NOT EXISTS %DB_NAME% CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
) else (
    mysql -u %DB_USER% -p%DB_PASS% -e "CREATE DATABASE IF NOT EXISTS %DB_NAME% CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
)

if %ERRORLEVEL% EQU 0 (
    echo.
    echo [SUCCESS] Database %DB_NAME% berhasil dibuat!
    echo.
    echo Langkah selanjutnya:
    echo 1. Update file .env dengan informasi database ini
    echo 2. Jalankan: php artisan migrate
    echo 3. Jalankan: php artisan db:seed
) else (
    echo.
    echo [ERROR] Gagal membuat database. Periksa kredensial MySQL Anda.
)

echo.
pause









