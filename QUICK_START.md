# Quick Start Guide - Sinarterang Abadi

## Setup Cepat (Laragon Windows)

### Opsi 1: Quick Setup (Recommended)
Jalankan script otomatis:
```bash
quick-setup.bat
```

Script ini akan:
1. ✅ Membuat database
2. ✅ Menjalankan migration
3. ✅ Menjalankan seeder
4. ✅ Setup storage link
5. ✅ Build assets

### Opsi 2: Manual Setup

#### 1. Setup Database
```bash
setup-laragon.bat
```

Atau manual:
```bash
mysql -u root -e "CREATE DATABASE sinarterangabadi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

#### 2. Update .env
Pastikan file `.env` sudah dikonfigurasi:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sinarterangabadi
DB_USERNAME=root
DB_PASSWORD=
```

#### 3. Jalankan Migration & Seeder
```bash
php artisan migrate
php artisan db:seed
```

#### 4. Setup Storage Link
```bash
php artisan storage:link
```

#### 5. Build Assets
```bash
npm run build
```

#### 6. Jalankan Server
```bash
php artisan serve
```

## Akses Website

- **Public Website**: http://localhost:8000
- **Admin Panel**: http://localhost:8000/admin/login

## Kredensial Default

- **Email**: admin@sinarterangabadi.co.id
- **Password**: password123

**⚠️ PENTING**: Ganti password setelah login pertama kali!

## Struktur Database

Setelah migration, database akan berisi:

- `admins` - Data admin
- `categories` - Kategori produk
- `brands` - Brand/merek cat
- `colors` - Warna cat
- `products` - Produk cat
- `store_info` - Informasi toko
- `personal_access_tokens` - Token untuk API (Sanctum)

## Troubleshooting

### Database tidak bisa dibuat
- Pastikan Laragon MySQL sudah running
- Cek di Laragon Control Panel apakah MySQL service aktif

### Migration error
```bash
php artisan migrate:fresh --seed
```
⚠️ Hati-hati: Ini akan menghapus semua data!

### Storage link error
```bash
php artisan storage:link --force
```

### Assets tidak muncul
```bash
npm install
npm run build
```

## Next Steps

1. ✅ Login ke admin panel
2. ✅ Ganti password admin
3. ✅ Update informasi toko
4. ✅ Tambah produk, kategori, brand, warna
5. ✅ Upload gambar produk
6. ✅ Test API dengan Postman

## API Testing

### Login untuk mendapatkan token:
```bash
POST http://localhost:8000/api/admin/login
Content-Type: application/json

{
  "email": "admin@sinarterangabadi.co.id",
  "password": "password123"
}
```

### Gunakan token untuk request berikutnya:
```
Authorization: Bearer {token}
```









