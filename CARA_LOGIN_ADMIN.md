# Cara Login Admin - Sinarterang Abadi

## 🔐 Cara Login Admin

### **Langkah 1: Pastikan Server Berjalan**

Jalankan server terlebih dahulu:
```bash
php artisan serve
```

Atau double-click: `JALANKAN_SEKARANG.bat`

---

### **Langkah 2: Buka Halaman Login**

Buka browser dan ketik URL berikut:

```
http://localhost:8000/admin/login
```

Atau bisa juga:
```
http://127.0.0.1:8000/admin/login
```

---

### **Langkah 3: Masukkan Kredensial**

**Kredensial Default Admin:**

| Field | Value |
|-------|-------|
| **Email** | `admin@sinarterangabadi.co.id` |
| **Password** | `password123` |

**Form Login:**
- Email: Masukkan email admin
- Password: Masukkan password
- Ingat saya: (Opsional) Centang jika ingin tetap login

---

### **Langkah 4: Klik Tombol Login**

Setelah mengisi email dan password, klik tombol **"Login"** (warna biru).

---

### **Langkah 5: Masuk ke Dashboard**

Jika login berhasil, Anda akan diarahkan ke:
```
http://localhost:8000/admin/dashboard
```

---

## 📋 Fitur Form Login

### **Tampilan Form:**
- ✅ Form login di tengah halaman
- ✅ Background abu-abu terang
- ✅ Card putih dengan shadow
- ✅ Input email dan password
- ✅ Checkbox "Ingat saya"
- ✅ Tombol login biru

### **Validasi:**
- ✅ Email harus format email yang valid
- ✅ Password wajib diisi
- ✅ Menampilkan error jika email/password salah
- ✅ Rate limiting: Maksimal 5 percobaan per menit

---

## ⚠️ Troubleshooting

### **Error: "Email atau password tidak valid"**

**Kemungkinan penyebab:**
1. Email atau password salah
2. Admin belum dibuat di database
3. Database belum di-seed

**Solusi:**
```bash
# Pastikan seeder sudah dijalankan
php artisan db:seed

# Atau reset database dan seed ulang
php artisan migrate:fresh --seed
```

---

### **Error: "Too Many Attempts"**

**Penyebab:** Terlalu banyak percobaan login (lebih dari 5x dalam 1 menit)

**Solusi:**
- Tunggu 1 menit, lalu coba lagi
- Atau clear cache:
```bash
php artisan cache:clear
php artisan config:clear
```

---

### **Tidak Bisa Akses Halaman Login**

**Cek:**
1. Server sudah berjalan? (`php artisan serve`)
2. URL benar? (`/admin/login`)
3. Route sudah terdaftar? (cek `php artisan route:list`)

---

## 🔑 Mengganti Password Admin

Setelah login pertama kali, **WAJIB** ganti password:

1. Login ke admin panel
2. Klik menu **"Profil"** di sidebar
3. Scroll ke bagian **"Update Password"**
4. Isi:
   - Password Saat Ini: `password123`
   - Password Baru: (password baru Anda)
   - Konfirmasi Password: (ulangi password baru)
5. Klik **"Update Password"**

---

## 📍 URL Penting

| Halaman | URL |
|---------|-----|
| **Login Admin** | `http://localhost:8000/admin/login` |
| **Dashboard Admin** | `http://localhost:8000/admin/dashboard` |
| **Produk** | `http://localhost:8000/admin/products` |
| **Kategori** | `http://localhost:8000/admin/categories` |
| **Brand** | `http://localhost:8000/admin/brands` |
| **Warna** | `http://localhost:8000/admin/colors` |
| **Informasi Toko** | `http://localhost:8000/admin/store` |
| **Profil** | `http://localhost:8000/admin/profile` |

---

## 🚪 Logout

Untuk logout:
1. Klik tombol **"Logout"** di pojok kanan atas (admin panel)
2. Atau akses langsung: `http://localhost:8000/admin/logout` (POST request)

Setelah logout, akan diarahkan kembali ke halaman login.

---

## ✅ Checklist Login

Sebelum login, pastikan:
- [ ] Server Laravel sudah berjalan
- [ ] Database sudah dibuat dan di-migrate
- [ ] Seeder sudah dijalankan (ada admin default)
- [ ] Assets sudah di-build (`npm run build`)
- [ ] Browser bisa mengakses `http://localhost:8000`

---

## 🎯 Quick Access

**Copy-paste URL ini di browser:**
```
http://localhost:8000/admin/login
```

**Kredensial:**
- Email: `admin@sinarterangabadi.co.id`
- Password: `password123`

---

## 💡 Tips

1. **Bookmark halaman login** untuk akses cepat
2. **Ganti password** setelah login pertama kali
3. **Gunakan "Ingat saya"** jika menggunakan komputer pribadi
4. **Jangan share kredensial** dengan orang lain

---

## 🔒 Keamanan

- ✅ Password di-hash dengan bcrypt
- ✅ Rate limiting pada login (5 attempts/minute)
- ✅ CSRF protection aktif
- ✅ Session management
- ✅ Input validation

---

Jika masih ada masalah, pastikan:
1. Database sudah di-setup dengan benar
2. Admin sudah dibuat via seeder
3. Server Laravel berjalan tanpa error

