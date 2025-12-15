@echo off
echo ========================================
echo Setup Database Laragon - Sinarterang Abadi
echo ========================================
echo.

REM Cek apakah Laragon MySQL tersedia
set MYSQL_PATH=C:\laragon\bin\mysql\mysql-8.0.30\bin\mysql.exe
if not exist "%MYSQL_PATH%" (
    REM Coba path alternatif
    set MYSQL_PATH=C:\laragon\bin\mysql\mysql-8.0.31\bin\mysql.exe
)

if not exist "%MYSQL_PATH%" (
    REM Coba menggunakan mysql dari PATH
    where mysql >nul 2>nul
    if %ERRORLEVEL% NEQ 0 (
        echo ERROR: MySQL tidak ditemukan
        echo Pastikan Laragon MySQL sudah terinstall
        pause
        exit /b 1
    )
    set MYSQL_PATH=mysql
)

set DB_NAME=sinarterangabadi
set DB_USER=root
set DB_PASS=

echo Membuat database %DB_NAME%...
echo.

"%MYSQL_PATH%" -u %DB_USER% -e "CREATE DATABASE IF NOT EXISTS %DB_NAME% CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

if %ERRORLEVEL% EQU 0 (
    echo.
    echo [SUCCESS] Database %DB_NAME% berhasil dibuat!
    echo.
    echo Update file .env...
    
    REM Update .env file
    if exist .env (
        powershell -Command "(Get-Content .env) -replace 'DB_DATABASE=.*', 'DB_DATABASE=%DB_NAME%' | Set-Content .env"
        powershell -Command "(Get-Content .env) -replace 'DB_USERNAME=.*', 'DB_USERNAME=%DB_USER%' | Set-Content .env"
        powershell -Command "(Get-Content .env) -replace 'DB_PASSWORD=.*', 'DB_PASSWORD=' | Set-Content .env"
        echo [SUCCESS] File .env berhasil diupdate!
    ) else (
        echo [WARNING] File .env tidak ditemukan
    )
    
    echo.
    echo ========================================
    echo Setup Database Selesai!
    echo ========================================
    echo.
    echo Langkah selanjutnya:
    echo 1. Pastikan Laragon MySQL sudah running
    echo 2. Jalankan: php artisan migrate
    echo 3. Jalankan: php artisan db:seed
    echo 4. Jalankan: php artisan storage:link
    echo.
) else (
    echo.
    echo [ERROR] Gagal membuat database
    echo Pastikan:
    echo - Laragon MySQL sudah running
    echo - MySQL service sudah aktif
    echo.
)

pause









