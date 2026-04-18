# Panduan Instalasi

## Persyaratan Sistem

Sebelum memulai, pastikan komputer Anda sudah terinstall:

- PHP 8.4
- Composer
- Node.js & NPM
- MySQL Database
- Laravel Herd (direkomendasikan)

## Langkah-Langkah Instalasi

### 1. Install Dependencies

Install semua package yang dibutuhkan:

```bash
composer install
npm install
```

**Penjelasan:**

- `composer install` - Menginstall package PHP
- `npm install` - Menginstall package JavaScript/CSS

### 2. Konfigurasi Environment

Salin file environment dan generate key aplikasi:

```bash
cp .env.example .env
php artisan key:generate
```

**Penjelasan:**

- File `.env` berisi konfigurasi aplikasi
- Key aplikasi digunakan untuk enkripsi data

### 3. Setup Database

Edit file `.env` dan sesuaikan dengan database Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=username_database
DB_PASSWORD=password_database
```

**Tips:**

- Buat database baru di MySQL sebelum melanjutkan
- Pastikan username dan password sudah benar

### 4. Jalankan Migrasi

Buat tabel-tabel di database:

```bash
php artisan migrate
```

**Penjelasan:**

- Perintah ini akan membuat tabel users, cache, jobs, dll

### 5. Isi Data Awal (Opsional)

Isi database dengan data contoh:

```bash
php artisan db:seed
```

**Hasil:**

- Membuat 50 user contoh
- Membuat 1 admin dengan kredensial:
    - Email: admin@example.com
    - Password: password

### 6. Build Assets

Compile file CSS dan JavaScript:

```bash
npm run build
```

**Untuk development dengan hot reload:**

```bash
npm run dev
```

**Penjelasan:**

- `npm run build` - Compile untuk production
- `npm run dev` - Compile dengan auto-reload saat file berubah

### 7. Akses Aplikasi

**Jika menggunakan Laravel Herd:**

- Aplikasi otomatis tersedia di: `http://base-pattern.test`

**Jika tidak menggunakan Herd:**

```bash
php artisan serve
```

- Aplikasi tersedia di: `http://localhost:8000`

## Daftar Route yang Tersedia

### Route Publik (Tanpa Login)

- `GET /` - Halaman beranda
- `GET /login` - Form login
- `POST /login` - Proses login
- `GET /register` - Form registrasi
- `POST /register` - Proses registrasi

### Route Terproteksi (Harus Login)

- `POST /logout` - Logout user
- `GET /users` - Daftar semua user (dengan pencarian & pagination)
- `GET /users/create` - Form tambah user
- `POST /users` - Simpan user baru
- `GET /users/{user}` - Detail user
- `GET /users/{user}/edit` - Form edit user (hanya profil sendiri)
- `PUT /users/{user}` - Update user (hanya profil sendiri)
- `DELETE /users/{user}` - Hapus user (hanya profil sendiri)

## Fitur-Fitur

### Sistem Autentikasi

- Implementasi manual (tanpa package tambahan)
- Login dengan email dan password
- Fitur "Ingat Saya"
- Pembatasan percobaan login (5 kali per menit)
- Manajemen session
- Registrasi dengan validasi
- Logout dengan pembersihan session

### Otorisasi

- Otorisasi berbasis policy
- User hanya bisa edit/hapus profil sendiri
- Semua user yang login bisa melihat daftar user

### Manajemen User

- Operasi CRUD lengkap
- Fitur pencarian
- Pagination
- Validasi form
- Flash messages
- Desain responsive dengan Tailwind CSS v4
- Arsitektur service layer
- Validasi Form Request

## Kredensial Default

Setelah menjalankan `php artisan db:seed`, Anda bisa login dengan:

- **Email**: admin@example.com
- **Password**: password

## Perintah Development

### Format Kode

Rapikan kode sesuai standar Laravel:

```bash
vendor/bin/pint
```

### Jalankan Test

```bash
php artisan test
```

### Bersihkan Cache

Jika ada masalah, coba bersihkan cache:

```bash
php artisan optimize:clear
```

### Lihat Daftar Route

```bash
php artisan route:list
```

### Lihat Daftar Perintah Artisan

```bash
php artisan list
```

## Troubleshooting

### Error: "No application encryption key has been specified"

**Solusi:**

```bash
php artisan key:generate
```

### Error: "SQLSTATE[HY000] [1045] Access denied"

**Solusi:**

- Periksa konfigurasi database di file `.env`
- Pastikan MySQL sudah berjalan
- Pastikan username dan password benar

### Error: "Class 'App\Models\User' not found"

**Solusi:**

```bash
composer dump-autoload
```

### Assets tidak muncul

**Solusi:**

```bash
npm run build
```

### Halaman blank/error 500

**Solusi:**

```bash
php artisan optimize:clear
chmod -R 775 storage bootstrap/cache
```

## Tips Pengembangan

1. **Selalu jalankan Pint sebelum commit:**

    ```bash
    vendor/bin/pint
    ```

2. **Gunakan `npm run dev` saat development:**
    - Auto-reload saat file berubah
    - Lebih cepat untuk testing

3. **Buat backup database secara berkala:**

    ```bash
    php artisan db:seed --class=BackupSeeder
    ```

4. **Gunakan Laravel Debugbar untuk debugging:**
    ```bash
    composer require barryvdh/laravel-debugbar --dev
    ```

## Bantuan Lebih Lanjut

- Dokumentasi Laravel: https://laravel.com/docs
- Dokumentasi Tailwind CSS: https://tailwindcss.com/docs
- Dokumentasi Pest: https://pestphp.com/docs

Jika ada pertanyaan, silakan buka issue di repository ini.
