# Panduan Setup Cepat

## Setup Awal

1. **Install Dependencies**
```bash
composer install
npm install
```

2. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Konfigurasi Database**
Edit file `.env` dan sesuaikan:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sinarterangabadi
DB_USERNAME=root
DB_PASSWORD=
```

4. **Jalankan Migration & Seeder**
```bash
php artisan migrate
php artisan db:seed
```

5. **Setup Storage Link**
```bash
php artisan storage:link
```

6. **Build Assets**
```bash
npm run build
```

7. **Jalankan Server**
```bash
php artisan serve
```

## Akses

- **Website Public**: http://localhost:8000
- **Admin Login**: http://localhost:8000/admin/login
  - Email: admin@sinarterangabadi.co.id
  - Password: password123

## Testing API dengan Postman

1. **Login untuk mendapatkan token**
   - POST http://localhost:8000/api/admin/login
   - Body (JSON):
     ```json
     {
       "email": "admin@sinarterangabadi.co.id",
       "password": "password123"
     }
     ```
   - Copy token dari response

2. **Gunakan token untuk request berikutnya**
   - Set Header: `Authorization: Bearer {token}`

3. **Test Public Endpoint**
   - GET http://localhost:8000/api/products
   - Tidak perlu authentication

## Troubleshooting

### Error: Storage link tidak ada
```bash
php artisan storage:link
```

### Error: Class not found
```bash
composer dump-autoload
```

### Error: Migration error
```bash
php artisan migrate:fresh --seed
```

### Error: Assets tidak muncul
```bash
npm run build
# atau untuk development
npm run dev
```









