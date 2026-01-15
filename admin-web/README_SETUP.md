# Sleepy Panda - Admin Dashboard

Dashboard admin untuk aplikasi tracking tidur Sleepy Panda.

## Setup Project

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Setup Database
Pastikan file `database/database.sqlite` sudah ada, atau buat dengan:
```bash
touch database/database.sqlite
```

### 4. Run Migrations
```bash
php artisan migrate
```

### 5. Seed Database (Data Dummy)
```bash
php artisan db:seed
```

Ini akan membuat:
- 1 admin user (email: admin@sleepypanda.com, password: password)
- 50 sample users dengan data sleep journals
- Beberapa insomnia alerts

### 6. Run Development Server
```bash
php artisan serve
```

Akses aplikasi di: http://localhost:8000

## Login Credentials

**Admin:**
- Email: admin@sleepypanda.com
- Password: password

## Fitur

1. **Dashboard** - Overview dengan charts dan statistics
2. **Jurnal/Report** - Laporan tidur harian, mingguan, dan bulanan
3. **Alert Insomnia** - Daftar alert insomnia terbaru
4. **Database User** - Management user dengan search dan filter

## Routes

- `/login` - Halaman login
- `/register` - Halaman registrasi
- `/dashboard` - Dashboard utama (protected)
- `/report` - Halaman report (protected)
- `/insomnia` - Halaman alert insomnia (protected)
- `/users` - Halaman database user (protected)

## Tech Stack

- Laravel 12
- PHP 8.2+
- SQLite (default)
- Chart.js untuk visualisasi data
- Blade templating
