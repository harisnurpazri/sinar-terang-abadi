@echo off
echo ========================================
echo Quick Setup - Sinarterang Abadi
echo ========================================
echo.

REM Setup Database
echo [1/5] Setup Database...
call setup-laragon.bat
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Gagal setup database
    pause
    exit /b 1
)

echo.
echo [2/5] Menjalankan Migration...
php artisan migrate
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Gagal menjalankan migration
    pause
    exit /b 1
)

echo.
echo [3/5] Menjalankan Seeder...
php artisan db:seed
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Gagal menjalankan seeder
    pause
    exit /b 1
)

echo.
echo [4/5] Setup Storage Link...
php artisan storage:link
if %ERRORLEVEL% NEQ 0 (
    echo WARNING: Gagal membuat storage link (mungkin sudah ada)
)

echo.
echo [5/5] Build Assets...
call npm run build
if %ERRORLEVEL% NEQ 0 (
    echo WARNING: Gagal build assets, coba jalankan: npm install
)

echo.
echo ========================================
echo Setup Selesai!
echo ========================================
echo.
echo Akses website:
echo - Public: http://localhost:8000
echo - Admin: http://localhost:8000/admin/login
echo.
echo Kredensial Admin:
echo - Email: admin@sinarterangabadi.co.id
echo - Password: password123
echo.
echo Jalankan server dengan:
echo php artisan serve
echo.
pause









