# Website Katalog Cat - Sinarterang Abadi

Website profesional untuk menampilkan katalog produk cat menggunakan Laravel 12 + MySQL dengan TailwindCSS.

## Fitur Utama

### Pengguna Umum
- Melihat katalog produk dengan informasi lengkap (gambar, nama, jenis, kategori, brand, ukuran kemasan, warna, harga, deskripsi)
- Filter produk berdasarkan kategori, brand, dan warna
- Pencarian produk
- Halaman detail produk
- Informasi toko

### Admin
- Login/Logout dengan keamanan tinggi
- CRUD lengkap untuk Produk, Kategori, Brand, dan Warna
- Mengelola informasi toko (alamat, kontak, deskripsi, banner)
- Update profil dan password sendiri
- Dashboard dengan statistik

### API RESTful
- Authentication (login, logout)
- CRUD Products, Categories, Brands, Colors
- Update Store Info
- Update Profile & Password
- Public endpoints untuk produk

## Teknologi

- **Backend**: Laravel 12
- **Database**: MySQL
- **Frontend**: Blade Templates + TailwindCSS 4
- **API**: Laravel Sanctum
- **Authentication**: Laravel Auth dengan guard terpisah untuk admin

## Instalasi

### Prerequisites
- PHP >= 8.2
- Composer
- MySQL
- Node.js & NPM

### Langkah Instalasi

1. **Clone repository**
```bash
git clone <repository-url>
cd project-material
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Konfigurasi database di `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=username
DB_PASSWORD=password
```

5. **Jalankan migrations dan seeders**
```bash
php artisan migrate
php artisan db:seed
```

6. **Setup storage link**
```bash
php artisan storage:link
```

7. **Build assets**
```bash
npm run build
# atau untuk development
npm run dev
```

8. **Jalankan server**
```bash
php artisan serve
```

## Kredensial Default Admin

- **Email**: admin@sinarterangabadi.co.id
- **Password**: password123

**PENTING**: Ganti password default setelah login pertama kali!

## Struktur Database

### Tables
- `admins` - Data admin
- `categories` - Kategori produk
- `brands` - Brand/Merek cat
- `colors` - Warna cat
- `products` - Produk cat
- `store_info` - Informasi toko

## API Endpoints

### Public Endpoints

#### Products
- `GET /api/products` - List produk (dengan filter)
- `GET /api/products/{id}` - Detail produk

**Query Parameters untuk GET /api/products:**
- `category_id` - Filter by category
- `brand_id` - Filter by brand
- `color_id` - Filter by color
- `search` - Pencarian
- `per_page` - Items per page (default: 15)

### Admin Endpoints (Requires Authentication)

#### Authentication
- `POST /api/admin/login` - Login admin
  ```json
  {
    "email": "admin@sinarterangabadi.co.id",
    "password": "password123"
  }
  ```
- `POST /api/admin/logout` - Logout (requires Bearer token)
- `GET /api/admin/me` - Get current admin info

#### Products CRUD
- `GET /api/admin/products` - List semua produk
- `POST /api/admin/products` - Create produk
- `GET /api/admin/products/{id}` - Detail produk
- `PUT /api/admin/products/{id}` - Update produk
- `DELETE /api/admin/products/{id}` - Delete produk

#### Categories CRUD
- `GET /api/admin/categories` - List kategori
- `POST /api/admin/categories` - Create kategori
- `GET /api/admin/categories/{id}` - Detail kategori
- `PUT /api/admin/categories/{id}` - Update kategori
- `DELETE /api/admin/categories/{id}` - Delete kategori

#### Brands CRUD
- `GET /api/admin/brands` - List brand
- `POST /api/admin/brands` - Create brand
- `GET /api/admin/brands/{id}` - Detail brand
- `PUT /api/admin/brands/{id}` - Update brand
- `DELETE /api/admin/brands/{id}` - Delete brand

#### Colors CRUD
- `GET /api/admin/colors` - List warna
- `POST /api/admin/colors` - Create warna
- `GET /api/admin/colors/{id}` - Detail warna
- `PUT /api/admin/colors/{id}` - Update warna
- `DELETE /api/admin/colors/{id}` - Delete warna

#### Store Info
- `GET /api/admin/store` - Get store info
- `PUT /api/admin/store` - Update store info

#### Profile
- `GET /api/admin/profile` - Get profile
- `PUT /api/admin/profile` - Update profile
- `PUT /api/admin/password` - Update password
  ```json
  {
    "current_password": "old_password",
    "password": "new_password",
    "password_confirmation": "new_password"
  }
  ```

### Authentication untuk API

Setelah login, gunakan token di header:
```
Authorization: Bearer {token}
```

## Keamanan

Fitur keamanan yang diterapkan:

1. **Password Hashing** - Menggunakan bcrypt
2. **CSRF Protection** - Aktif untuk web routes
3. **Input Validation** - Validasi ketat pada semua input
4. **Input Sanitization** - Sanitasi input untuk mencegah XSS
5. **SQL Injection Protection** - Menggunakan Eloquent ORM
6. **Rate Limiting** - Rate limiting pada login (5 attempts per minute)
7. **Image Upload Validation** - Validasi format dan ukuran gambar
8. **Authentication Middleware** - Proteksi routes admin
9. **API Token Authentication** - Sanctum untuk API

## Struktur Project

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Admin controllers
│   │   ├── Api/            # API controllers
│   │   └── Public/         # Public controllers
│   └── Requests/
│       └── Admin/          # Form request validations
├── Models/                 # Eloquent models
database/
├── migrations/             # Database migrations
└── seeders/               # Database seeders
resources/
└── views/
    ├── admin/             # Admin views
    ├── public/            # Public views
    └── layouts/           # Layout templates
routes/
├── web.php                # Web routes
└── api.php                # API routes
```

## Penggunaan

### Web Interface

1. **Public**: Akses melalui `http://localhost:8000`
2. **Admin**: Login di `http://localhost:8000/admin/login`

### API Testing dengan Postman

1. Import collection dari file `postman_collection.json` (jika tersedia)
2. Atau gunakan endpoints di atas
3. Untuk authenticated endpoints, login dulu untuk mendapatkan token
4. Set token di Authorization header sebagai Bearer token

## Development

### Menjalankan Development Server
```bash
php artisan serve
npm run dev
```

### Menjalankan Tests
```bash
php artisan test
```

### Code Style
```bash
php artisan pint
```

## Kontribusi

1. Fork repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

## License

Proprietary - Sinarterang Abadi

## Support

Untuk bantuan, hubungi: info@sinarterangabadi.co.id
