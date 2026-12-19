# 🍽️ Court Order — Food Court Ordering System

Court Order adalah aplikasi web untuk mengelola pemesanan makanan di food court, dibangun untuk kompetisi **Techcomfest**. Pelanggan dapat memesan dari beberapa merchant sekaligus dalam satu food court, sementara merchant, pemilik food court, dan superadmin masing-masing punya dashboard untuk mengelola operasionalnya.

Dibangun dengan **Laravel 13**, **Blade**, dan **Tailwind CSS 4**.

## ✨ Fitur Utama

### Untuk Pelanggan
- Landing page dengan carousel banner food court
- Pilih food court lalu jelajahi semua merchant di dalamnya
- Lihat menu tiap merchant, diurutkan dengan tag bestseller
- Keranjang belanja lintas-merchant (disimpan di `localStorage`)
- Checkout dengan data diri pelanggan
- Pelacakan status pesanan per merchant secara real-time

### Untuk Merchant
- Dashboard ringkasan pesanan dan pendapatan hari ini
- Kelola pesanan (terima, proses, selesaikan)
- CRUD menu lengkap dengan kategori dan upload foto
- Tandai menu sebagai bestseller

### Untuk Pemilik Food Court (Owner)
- Dashboard overview merchant dan pendapatan
- Registrasi dan pengelolaan merchant
- Upload banner untuk landing page
- Pengaturan detail food court (nama, lokasi, jam operasional)

### Untuk Superadmin
- Dashboard statistik seluruh sistem
- CRUD food court
- Registrasi akun pemilik food court

## 🛠️ Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | Laravel 13 (PHP ^8.4) |
| Frontend | Blade, Vite |
| Database | MySQL / PostgreSQL |
| Testing | Pest |
| Auth | Session-based, role middleware (customer, merchant, owner, superadmin) |
| Mail | Resend |

## 🚀 Instalasi Cepat

```bash
# 1. Install dependencies
composer install
npm install

# 2. Konfigurasi environment
cp .env.example .env
php artisan key:generate

# 3. Atur koneksi database di .env, lalu jalankan migrasi + seeder
php artisan migrate --seed

# 4. Buat symlink storage untuk upload file
php artisan storage:link

# 5. Build asset frontend
npm run build

# 6. Jalankan server
php artisan serve
```

Buka di browser: `http://localhost:8000`

Panduan instalasi lengkap, kredensial demo login, palet warna, dan struktur proyek tersedia di [`INSTALLATION.md`](INSTALLATION.md).

## 📂 Struktur Proyek (ringkas)

```
app/
├── Http/Controllers/     # AuthController, Customer/Merchant/Owner/Superadmin Controllers
├── Http/Middleware/      # RoleMiddleware
├── Models/               # User, Foodcourt, Merchant, MenuItem, Order, OrderItem, Banner, AuditLog
└── Services/             # AnalyticsService, CheckoutService
database/
├── migrations/
└── seeders/
resources/views/
├── layouts/              # app, dashboard, foodcourt, merchant, superadmin
├── auth/
├── customer/
├── merchant/
├── owner/
└── superadmin/
tests/Feature/            # Pest feature tests
```

## 🧪 Testing

```bash
php artisan test
# atau
vendor/bin/pest
```

## 📄 Lisensi

Proyek ini dibangun di atas framework [Laravel](https://laravel.com), yang bersumber terbuka di bawah lisensi [MIT](https://opensource.org/licenses/MIT).
