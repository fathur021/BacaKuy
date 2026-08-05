<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-red" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2+-blue" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/DB-SQLite-green" alt="SQLite">
</p>

# BacaKuy

**BacaKuy** adalah platform blog sederhana untuk menulis, mengelola, dan berbagi artikel. Dibangun dengan Laravel 12, Tailwind CSS, dan SQLite.

## Fitur

### Untuk Publik (tanpa login)
- Halaman beranda dengan artikel terbaru & daftar kategori
- Halaman detail artikel (`/articles/{post}`) — hanya menampilkan artikel **publish**
- Halaman kategori berisi daftar artikel publish di kategori tersebut

### Untuk Pengguna Terdaftar
- Dashboard admin dengan kartu statistik (total/publish/draft post, kategori)
- CRUD **Post** (tambah, lihat, edit, hapus) + upload gambar
- CRUD **Kategori**
- Setiap pengguna **hanya bisa melihat/mengelola post miliknya sendiri** (post orang lain = 403)
- Profil pengguna (edit nama/email, ubah password, hapus akun)

## Teknologi

- [Laravel 12](https://laravel.com) — framework PHP
- [Laravel Breeze](https://laravel.com/docs/12.x/starter-kits) — autentikasi (login, register, verified email)
- [Tailwind CSS](https://tailwindcss.com) v3 — styling
- [SQLite](https://www.sqlite.org) — database

## Persyaratan

- PHP 8.2+
- Composer
- Node.js & npm

## Instalasi

1. **Clone repository**

   ```bash
   git clone <url-repo> BacaKuy
   cd BacaKuy
   ```

2. **Install dependency PHP & JS**

   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi environment**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Pastikan di `.env`:

   ```env
   APP_NAME=BacaKuy
   DB_CONNECTION=sqlite
   ```

4. **Buat database & jalankan migrasi**

   ```bash
   php -r "touch('database/database.sqlite');"
   php artisan migrate
   ```

5. **Buat symlink storage (untuk gambar upload)**

   ```bash
   php artisan storage:link
   ```

6. **Build asset frontend**

   ```bash
   npm run build
   ```

7. **Jalankan server**

   ```bash
   php artisan serve
   ```

   Buka `http://localhost:8000`.

## Akun

Daftar lewat tombol **Register** di halaman beranda, atau buat via tinker:

```bash
php artisan tinker --execute "App\Models\User::create(['name' => 'Nama', 'email' => 'email@example.com', 'password' => bcrypt('password')]);"
```

## Route Utama

| Method | URI                    | Nama               | Akses  | Keterangan                    |
|--------|------------------------|--------------------|--------|-------------------------------|
| GET    | `/`                    | —                  | publik | Beranda                       |
| GET    | `/articles/{post}`     | `articles.show`    | publik | Detail artikel (publish saja) |
| GET    | `/categories/{category}` | `categories.show` | publik | Artikel per kategori          |
| GET    | `/dashboard`           | `dashboard`        | auth   | Dashboard admin               |
| GET/POST | `/posts` ...         | `posts.*`          | auth   | CRUD post (punya sendiri)     |
| GET/POST | `/categories` ...    | `categories.*`     | auth   | CRUD kategori                 |

## Struktur Folder Utama

```
app/
├── Http/Controllers/
│   ├── ArticleController.php      # halaman artikel publik
│   ├── CategoryController.php     # CRUD & halaman kategori
│   ├── DashboardController.php    # dashboard admin
│   ├── PostController.php         # CRUD post (hanya milik sendiri)
│   └── WelcomeController.php      # halaman beranda
├── Models/Post.php, Category.php
└── View/Components/PublicLayout.php

resources/views/
├── welcome.blade.php              # beranda
├── articles/show.blade.php        # detail artikel publik
├── layouts/                       # app, public, sidebar, topbar, guest
├── posts/                         # index, create, edit, show (admin)
├── categories/                    # index, create, edit, show (publik)
└── dashboard.blade.php            # dashboard admin
```

## Lisensi

Proyek ini dibangun untuk keperluan pembelajaran dan bebas dimodifikasi.
