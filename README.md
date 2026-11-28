<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-red" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2+-blue" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/MySQL-8.4-orange" alt="MySQL 8.4">
  <img src="https://img.shields.io/badge/Tailwind-CSS-38bdf8" alt="Tailwind CSS">
</p>

# BacaKuy

**BacaKuy** adalah portal berita berbasis database dengan CMS dua peran: `pembaca` dan `admin`. Publik bisa membaca artikel, mengikuti tagar, membuka halaman statis, dan mengirim komentar tanpa login. CMS hanya bisa diakses oleh `admin`.

## Fitur

### Untuk publik (tanpa login)
- Beranda dengan artikel utama, kilas berita, laporan khusus, dan pilihan redaksi
- Halaman detail artikel (`/articles/{post}`) — hanya artikel berstatus `publish`
- Halaman kategori, halaman penulis, pencarian, halaman statis, dan RSS (`/feed`)
- Komentar tamu tanpa login: masuk antrean `pending`, tampil di artikel setelah disetujui admin; surel hanya terlihat di CMS

### Untuk admin
- Dashboard statistik konten
- CRUD artikel, kategori, halaman statis, dan anggota tim
- Antrean review artikel serta moderasi komentar (setujui/tolak)
- Tagar, pustaka media, dan pengaturan portal dari database
- Analisis konten dan unduhan laporan CSV

Peran `pembaca` hanya bisa mengelola profilnya sendiri. Artikel yang dikelola di CMS terbatas pada artikel milik admin yang sedang login.

> **Catatan:** halaman “Analisis Trafik” merangkum data yang sudah ada (artikel, komentar, pengguna, kategori). Belum ada pencatatan kunjungan per artikel, jadi angkanya bukan trafik sungguhan.

## Teknologi

- [Laravel 12](https://laravel.com) — framework PHP
- [Laravel Breeze](https://laravel.com/docs/12.x/starter-kits) — autentikasi
- [Tailwind CSS](https://tailwindcss.com) — styling via Vite
- MySQL 8.4 di Docker — database aplikasi
- PHP lokal menjalankan aplikasi (bukan di container)

## Persyaratan

- PHP 8.2+ dengan ekstensi `pdo_mysql`, `dom`, dan `libxml`
- Composer
- Node.js & npm
- Docker beserta `docker compose`

## Instalasi

1. **Clone repository**

   ```bash
   git clone <url-repo> BacaKuy
   cd BacaKuy
   ```

2. **Jalankan database**

   ```bash
   docker compose up -d
   ```

   MySQL berjalan di port `3306`, phpMyAdmin di `http://localhost:8081`.

3. **Install dependensi**

   ```bash
   composer install
   npm install
   ```

4. **Siapkan environment**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Pastikan bagian database di `.env` sesuai dengan `docker-compose.yml`:

   ```env
   APP_NAME=BacaKuy
   APP_ENV=local
   APP_DEBUG=false
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bacakuy
   DB_USERNAME=bacakuy
   DB_PASSWORD=password
   ```

5. **Migrasi dan isi data awal**

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

   Seeder membuat satu akun uji, halaman statis, pengaturan portal, dan tujuh artikel berjudul awalan `Contoh`.

6. **Build aset frontend**

   ```bash
   npm run build
   ```

   Saat mengembangkan tampilan, jalankan `npm run dev` atau `composer dev` agar aset ikut segar.

7. **Jalankan aplikasi**

   ```bash
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`.

## Akun

Pendaftaran lewat halaman `/register` menghasilkan peran `pembaca`. Untuk membuat admin lokal:

```bash
php artisan tinker --execute "App\Models\User::create(['name' => 'Admin BacaKuy', 'email' => 'admin@bacakuy.test', 'password' => Illuminate\Support\Facades\Hash::make('SANDI_KUAT_ANDA'), 'role' => 'admin']);"
```

Seeder juga membuat `test@example.com` dengan kata sandi `password` hanya untuk keperluan uji lokal. Hapus atau ganti kata sandinya sebelum dipakai di luar lokal.

Setelah artikel sungguhan cukup, hapus artikel `Contoh …` lewat CMS dan hapus pemanggilan `DemoArticleSeeder` dari `database/seeders/DatabaseSeeder.php`.

## Perintah pengembangan

```bash
php artisan test          # menjalankan seluruh tes
vendor/bin/pest           # cara alternatif menjalankan tes
vendor/bin/pint --dirty   # merapikan file PHP yang berubah
composer audit --locked   # memeriksa kerentanan dependensi
```

## Route utama

| Method | URI | Akses | Keterangan |
| --- | --- | --- | --- |
| GET | `/` | publik | Beranda |
| GET | `/articles/{post}` | publik | Detail artikel publish |
| GET | `/categories/{category}` | publik | Artikel per kategori |
| GET | `/authors/{user}` | publik | Halaman penulis |
| GET | `/search` | publik | Pencarian artikel |
| GET | `/feed` | publik | RSS |
| GET | `/halaman/{staticPage}` | publik | Halaman statis |
| POST | `/articles/{post}/comments` | publik | Kirim komentar tamu |
| GET | `/dashboard` | admin | Ringkasan konten |
| GET/PUT/DELETE | `/posts` | admin | Kelola artikel |
| GET/PATCH | `/reviews`, `/comments` | admin | Review & moderasi |
| GET | `/analytics`, `/tags`, `/media`, `/team` | admin | CMS lainnya |
| GET/PATCH | `/settings`, `/pages` | admin | Pengaturan & halaman statis |
| GET/PATCH | `/profile` | auth | Profil pengguna |

## Struktur folder utama

```
app/Http/Controllers/
├── Auth/          # login, register, sandi, verifikasi
├── Cms/           # dashboard, artikel, review, komentar, analitik, dll.
├── Profile/       # profil pengguna
└── PublicSite/    # beranda, artikel, kategori, penulis, pencarian, RSS
app/Http/Middleware/EnsureUserIsAdmin.php
app/Models/        # Post, Category, Comment, User, StaticPage, SiteSetting
resources/views/
├── articles/, auth/, categories/, cms/, posts/, static-pages/
└── layouts/       # app, public, sidebar, topbar, guest
database/seeders/  # data awal dan artikel contoh
```

## Keamanan

- `APP_DEBUG=false`; aktifkan HTTPS dan biarkan cookie aman otomatis saat `APP_ENV=production`.
- Akses CMS memakai `auth` + `admin`; artikel publik hanya berstatus `publish`.
- Unggahan dibatasi JPEG/PNG/WebP maksimal 2 MB; SVG ditolak.
- Isi artikel dibersihkan lewat `Post::safeContent()` sebelum dicetak sebagai HTML.
- Pembatasan percobaan: login 5 kali, register/lupa sandi/reset sandi 6 kali, komentar 10 kali per menit.

## Belum aktif

- Form newsletter di beranda masih berupa tampilan, belum memproses data.
- Pencatatan trafik sungguhan dan pemilihan artikel unggulan manual belum tersedia.

## Lisensi

Proyek ini dibangun untuk keperluan pembelajaran dan bebas dimodifikasi.
