#!/bin/bash

echo "========================================"
echo "Setup Database - Sinarterang Abadi"
echo "========================================"
echo ""

# Cek apakah MySQL tersedia
if ! command -v mysql &> /dev/null; then
    echo "ERROR: MySQL tidak ditemukan"
    echo "Pastikan MySQL sudah terinstall"
    exit 1
fi

# Input informasi MySQL
read -p "Username MySQL (default: root): " DB_USER
DB_USER=${DB_USER:-root}

read -sp "Password MySQL (kosongkan jika tidak ada): " DB_PASS
echo ""

read -p "Nama Database (default: sinarterangabadi): " DB_NAME
DB_NAME=${DB_NAME:-sinarterangabadi}

echo ""
echo "Membuat database $DB_NAME..."

# Buat database
if [ -z "$DB_PASS" ]; then
    mysql -u "$DB_USER" -e "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
else
    mysql -u "$DB_USER" -p"$DB_PASS" -e "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
fi

if [ $? -eq 0 ]; then
    echo ""
    echo "[SUCCESS] Database $DB_NAME berhasil dibuat!"
    echo ""
    echo "Langkah selanjutnya:"
    echo "1. Update file .env dengan informasi database ini"
    echo "2. Jalankan: php artisan migrate"
    echo "3. Jalankan: php artisan db:seed"
else
    echo ""
    echo "[ERROR] Gagal membuat database. Periksa kredensial MySQL Anda."
fi

echo ""









