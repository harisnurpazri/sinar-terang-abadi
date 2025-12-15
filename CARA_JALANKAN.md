# Cara Menjalankan Website Sinarterang Abadi

## 📋 Prerequisites (Yang Harus Ada)

1. ✅ Laragon sudah terinstall dan running
2. ✅ MySQL service aktif di Laragon
3. ✅ PHP sudah terinstall (biasanya sudah ada di Laragon)
4. ✅ Node.js sudah terinstall (untuk build assets)

## 🚀 Cara Menjalankan (Pilih Salah Satu)

### **Cara 1: Quick Start (Paling Mudah) ⭐**

1. **Buka Command Prompt atau PowerShell**
   - Tekan `Win + R`
   - Ketik `cmd` atau `powershell`
   - Tekan Enter

2. **Masuk ke folder project**
   ```bash
   cd C:\laragon\www\project-material
   ```

3. **Jalankan script setup (jika belum setup database)**
   ```bash
   quick-setup.bat
   ```
   Atau jika sudah setup, langsung ke langkah 4.

4. **Jalankan server**
   ```bash
   php artisan serve
   ```

5. **Buka browser**
   - Ketik: `http://localhost:8000`
   - Atau: `http://127.0.0.1:8000`

---

### **Cara 2: Menggunakan Script Otomatis**

#### Untuk Development (dengan hot reload):
```bash
start-dev.bat
```
Script ini akan membuka 2 terminal:
- Terminal 1: Vite dev server (untuk CSS/JS)
- Terminal 2: Laravel server

#### Untuk Production:
```bash
start-production.bat
```

---

### **Cara 3: Manual Step by Step**

#### Langkah 1: Setup Database (Jika Belum)
```bash
# Buat database
setup-laragon.bat

# Atau manual via MySQL
mysql -u root -e "CREATE DATABASE sinarterangabadi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

#### Langkah 2: Update .env
Pastikan file `.env` sudah benar:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sinarterangabadi
DB_USERNAME=root
DB_PASSWORD=
```

#### Langkah 3: Migration & Seeder
```bash
php artisan migrate
php artisan db:seed
```

#### Langkah 4: Setup Storage Link
```bash
php artisan storage:link
```

#### Langkah 5: Build Assets
```bash
npm install
npm run build
```

#### Langkah 6: Jalankan Server
```bash
php artisan serve
```

---

## 🌐 Akses Website

Setelah server berjalan, akses:

- **Website Public**: http://localhost:8000
- **Admin Panel**: http://localhost:8000/admin/login

### Kredensial Admin:
- **Email**: `admin@sinarterangabadi.co.id`
- **Password**: `password123`

⚠️ **PENTING**: Ganti password setelah login pertama kali!

---

## 🔧 Troubleshooting

### Error: "Vite manifest not found"
**Solusi:**
```bash
npm run build
```

### Error: "Database connection failed"
**Solusi:**
1. Pastikan Laragon MySQL service aktif
2. Cek file `.env` sudah benar
3. Pastikan database sudah dibuat

### Error: "Class not found"
**Solusi:**
```bash
composer dump-autoload
```

### Error: "Storage link failed"
**Solusi:**
```bash
php artisan storage:link --force
```

### Port 8000 sudah digunakan
**Solusi:**
```bash
# Gunakan port lain
php artisan serve --port=8001
```

---

## 📝 Catatan Penting

1. **Development Mode**: 
   - Gunakan `npm run dev` untuk development (perubahan langsung terlihat)
   - Jalankan di terminal terpisah dari `php artisan serve`

2. **Production Mode**:
   - Gunakan `npm run build` untuk build assets
   - Lalu jalankan `php artisan serve`

3. **Stop Server**:
   - Tekan `Ctrl + C` di terminal yang menjalankan server

4. **Restart Server**:
   - Stop server (Ctrl + C)
   - Jalankan lagi `php artisan serve`

---

## 🎯 Quick Commands

```bash
# Setup lengkap (sekali saja)
quick-setup.bat

# Jalankan development
start-dev.bat

# Jalankan production
start-production.bat

# Atau manual
php artisan serve
```

---

## ✅ Checklist Sebelum Menjalankan

- [ ] Laragon MySQL service aktif
- [ ] Database sudah dibuat
- [ ] File `.env` sudah dikonfigurasi
- [ ] Migration sudah dijalankan (`php artisan migrate`)
- [ ] Seeder sudah dijalankan (`php artisan db:seed`)
- [ ] Assets sudah di-build (`npm run build`)
- [ ] Storage link sudah dibuat (`php artisan storage:link`)

---

## 🆘 Butuh Bantuan?

Jika masih ada masalah, cek:
1. Laragon Control Panel - pastikan MySQL aktif
2. File `.env` - pastikan konfigurasi database benar
3. Terminal error messages - baca pesan error dengan teliti









