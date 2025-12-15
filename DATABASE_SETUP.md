# Panduan Setup Database

## Cara 1: Menggunakan Script Otomatis (Recommended)

### Windows
```bash
setup-database.bat
```

### Linux/Mac
```bash
chmod +x setup-database.sh
./setup-database.sh
```

### PHP Script (Cross-platform)
```bash
php setup-database.php
```

## Cara 2: Manual Setup

### 1. Buat Database via MySQL Command Line

```bash
mysql -u root -p
```

Kemudian jalankan:
```sql
CREATE DATABASE sinarterangabadi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### 2. Atau menggunakan file SQL

```bash
mysql -u root -p < database.sql
```

### 3. Update file .env

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sinarterangabadi
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Jalankan Migration & Seeder

```bash
php artisan migrate
php artisan db:seed
```

### 5. Setup Storage Link

```bash
php artisan storage:link
```

## Cara 3: Menggunakan phpMyAdmin

1. Buka phpMyAdmin (biasanya di http://localhost/phpmyadmin)
2. Klik "New" untuk membuat database baru
3. Nama database: `sinarterangabadi`
4. Collation: `utf8mb4_unicode_ci`
5. Klik "Create"
6. Update file `.env` dengan informasi database
7. Jalankan `php artisan migrate` dan `php artisan db:seed`

## Verifikasi Database

Setelah setup, verifikasi dengan:

```bash
php artisan tinker
```

Kemudian:
```php
DB::connection()->getPdo();
// Jika berhasil, akan menampilkan PDO object
```

Atau:
```php
\App\Models\Admin::count();
// Harusnya mengembalikan 1 (admin default)
```

## Troubleshooting

### Error: Access denied
- Pastikan username dan password MySQL benar
- Pastikan user memiliki permission untuk membuat database

### Error: Database already exists
- Database sudah ada, lanjutkan ke langkah migration

### Error: Connection refused
- Pastikan MySQL server sedang berjalan
- Cek host dan port di file .env

### Error: Unknown database
- Pastikan nama database di .env sesuai dengan yang dibuat
- Pastikan sudah menjalankan `php artisan migrate`

## Informasi Database Default

- **Nama Database**: sinarterangabadi
- **Charset**: utf8mb4
- **Collation**: utf8mb4_unicode_ci
- **Admin Default**: 
  - Email: admin@sinarterangabadi.co.id
  - Password: password123

**PENTING**: Ganti password admin setelah login pertama kali!









