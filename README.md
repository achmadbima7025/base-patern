# Laravel Base Pattern

Aplikasi Laravel 13 modern dengan sistem autentikasi lengkap dan manajemen user.

## Fitur Utama

### 🔐 Sistem Autentikasi

- Implementasi autentikasi manual (tanpa starter kit)
- Login dengan email dan password
- Fitur "Ingat Saya" (Remember Me)
- Pembatasan percobaan login (5 kali per menit)
- Manajemen session dengan proteksi CSRF
- Registrasi user dengan validasi
- Logout aman dengan pembersihan session

### 👥 Manajemen User

- Operasi CRUD lengkap (Create, Read, Update, Delete)
- Fitur pencarian berdasarkan nama atau email
- Pagination untuk daftar user
- Otorisasi berbasis policy
- User hanya bisa edit/hapus profil sendiri
- Arsitektur service layer
- Validasi menggunakan Form Request

### 🎨 Tampilan Modern

- Tailwind CSS v4
- Desain responsive (mobile-friendly)
- Komponen Blade yang reusable
- Flash messages untuk feedback user
- Interface yang bersih dan intuitif

### 🏗️ Arsitektur

- Pattern service layer
- Siap untuk repository pattern
- Otorisasi berbasis policy
- Validasi Form Request
- Implicit route model binding

## Teknologi yang Digunakan

- **PHP**: 8.4
- **Laravel**: 13.5.0
- **Database**: MySQL
- **Frontend**: Tailwind CSS v4
- **Testing**: Pest 4.6.1

## Cara Instalasi Cepat

Lihat [SETUP.md](SETUP.md) untuk panduan instalasi lengkap.

```bash
# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Konfigurasi database di .env lalu jalankan
php artisan migrate
php artisan db:seed

# Build assets
npm run build

# Akses di http://base-pattern.test (dengan Laravel Herd)
```

## Akun Default

Setelah seeding:

- **Email**: admin@example.com
- **Password**: password

## Struktur Project

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   ├── LoginController.php
│   │   │   └── RegisterController.php
│   │   └── UserController.php
│   └── Requests/
│       ├── Auth/
│       │   ├── LoginRequest.php
│       │   └── RegisterRequest.php
│       ├── StoreUserRequest.php
│       └── UpdateUserRequest.php
├── Models/
│   └── User.php
├── Policies/
│   └── UserPolicy.php
└── Services/
    └── UserService.php

resources/
├── views/
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── components/
│   │   ├── form/
│   │   │   ├── input.blade.php
│   │   │   ├── textarea.blade.php
│   │   │   ├── select.blade.php
│   │   │   ├── checkbox.blade.php
│   │   │   ├── radio.blade.php
│   │   │   └── button.blade.php
│   │   └── card.blade.php
│   ├── layouts/
│   │   ├── app.blade.php
│   │   ├── guest.blade.php
│   │   └── partials/
│   │       ├── header.blade.php
│   │       └── footer.blade.php
│   ├── users/
│   │   ├── index.blade.php
│   │   ├── show.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   └── home.blade.php
└── css/
    └── app.css
```

## Panduan Development

### Format Kode

```bash
vendor/bin/pint
```

### Jalankan Test

```bash
php artisan test
```

### Bersihkan Cache

```bash
php artisan optimize:clear
```

## Dokumentasi Tambahan

- [SETUP.md](SETUP.md) - Panduan instalasi lengkap
- [COMPONENTS.md](COMPONENTS.md) - Dokumentasi komponen form
- Demo komponen: `/components-demo`

## Lisensi

Project ini adalah open-source software dengan lisensi MIT.
