@echo off
echo ========================================
echo Starting Development Server
echo ========================================
echo.

REM Cek apakah assets sudah di-build
if not exist "public\build\manifest.json" (
    echo Assets belum di-build, building now...
    call npm run build
    echo.
)

echo Starting Vite dev server...
start "Vite Dev Server" cmd /k "npm run dev"

timeout /t 2 /nobreak >nul

echo Starting Laravel server...
echo.
echo Website akan tersedia di:
echo - Public: http://localhost:8000
echo - Admin: http://localhost:8000/admin/login
echo.
echo Tekan Ctrl+C untuk stop server
echo.

php artisan serve









