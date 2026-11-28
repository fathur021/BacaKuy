<div align="center">

# 📰 BacaKuy

### Cerita yang terbaca, bukan sekadar tayang.

[![Laravel 12](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![MySQL 8.4](https://img.shields.io/badge/MySQL-8.4-00758F?logo=mysql&logoColor=white)](https://www.mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-CSS-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Pest](https://img.shields.io/badge/tests-118%20lolos-22c55e)](https://pestphp.com)

`Portal berita + CMS dua peran` · `data asli dari MySQL` · `PHP lokal, database di Docker`

</div>

---

## ⚡ Sekilas

| | |
| --- | --- |
| 🧭 **Bentuk** | Portal publik + CMS |
| 👥 **Peran** | `pembaca` dan `admin` — tidak ada peran lain |
| 🗄️ **Database** | MySQL 8.4 di Docker, aplikasi tetap di PHP lokal |
| 🧱 **Tampilan** | Blade + Tailwind lewat Vite |
| 🧪 **Tes** | Pest, 118 pemeriksaan lolos |
| 📍 **Alamat** | `http://127.0.0.1:8000` |
| 🧰 **Database viewer** | `http://localhost:8081` |

> [!NOTE]
> Publik bisa membaca dan berkomentar tanpa login. Semua halaman CMS berada di balik `auth` + `admin`.

---

## 🎯 Peta fitur

<details>
<summary><b>👀 Publik — tanpa login</b></summary>

- Beranda dengan artikel utama, kilas berita, laporan khusus, dan pilihan redaksi yang benar-benar bisa diklik
- Detail artikel (`/articles/{post}`) hanya untuk yang berstatus `publish`
- Kategori, halaman penulis, pencarian, halaman statis, dan RSS (`/feed`)
- Komentar tamu masuk antrean `pending`; nama muncul di artikel setelah disetujui, surel tetap tersimpan di CMS

</details>

<details>
<summary><b>🛠️ Admin — setelah masuk</b></summary>

- Dashboard ringkasan konten
- Kelola artikel, kategori, halaman statis, dan anggota tim
- Antrean review artikel dan moderasi komentar
- Tagar, pustaka media, dan pengaturan portal dari database
- Unduh laporan CSV dari halaman analitik

</details>

<details>
<summary><b>🙋 Pembaca — setelah masuk</b></summary>

- Profil: ubah nama/surel, ganti kata sandi, hapus akun
- Peran bawaan saat daftar adalah `pembaca`, bukan admin

</details>

> [!IMPORTANT]
> Halaman “Analisis Trafik” **jujur**: ia merangkum artikel, komentar, pengguna, dan kategori dari database. Belum ada pencatatan kunjungan per artikel, jadi angkanya bukan trafik sungguhan.

---

## 🧠 Cara kerja singkat

```mermaid
flowchart LR
    Publik --> Beranda
    Publik --> Artikel
    Publik -->|komentar tamu| Antrean[pending]
    Admin --> CMS
    CMS -->|setujui| Antrean
    CMS --> Database[(MySQL)]
    Beranda --> Database
    Artikel --> Database
```

Artikel yang masih `draft` tidak pernah sampai ke halaman publik. Komentar baru menunggu persetujuan redaksi sebelum tampil.

---

## 🚀 Nyalakan dalam 5 langkah

```bash
docker compose up -d                       # MySQL 8.4 + phpMyAdmin
composer install && npm install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed && php artisan storage:link
npm run build && php artisan serve
```

Buka `http://127.0.0.1:8000`. Untuk mengintai tabel, buka `http://localhost:8081`.

`.env.example` sudah memakai kredensial lokal dari `docker-compose.yml`. Ganti kredensial itu sebelum dipakai di luar komputer sendiri.

> [!TIP]
> Di PowerShell, salin env dengan `Copy-Item .env.example .env`. Tanda `&&` butuh PowerShell 7+; kalau lebih lama, jalankan satu per satu.

---

## 🔑 Siapa masuk ke mana

| Akun | Cara dibuat | Bisa apa |
| --- | --- | --- |
| `pembaca` | Daftar di `/register` | Profil saja |
| `admin` | Dibuat manual lewat tinker | Seluruh CMS |

```bash
php artisan tinker --execute "App\Models\User::create(['name' => 'Admin BacaKuy', 'email' => 'admin@bacakuy.test', 'password' => Illuminate\Support\Facades\Hash::make('SANDI_KUAT_ANDA'), 'role' => 'admin']);"
```

Seeder membuat `test@example.com` dengan kata sandi `password` untuk uji lokal, plus halaman statis, pengaturan portal, dan tujuh artikel berawalan `Contoh`. Setelah artikel sungguhan cukup, hapus artikel contoh lewat CMS dan hapus pemanggilan `DemoArticleSeeder` dari `database/seeders/DatabaseSeeder.php`.

---

## 🛡️ Pengaman yang sudah dipasang

- `APP_DEBUG=false`, cookie aman otomatis saat `APP_ENV=production`
- CMS tertutup `auth` + `admin`; artikel publik hanya `publish`
- Isi artikel dibersihkan lewat `Post::safeContent()` sebelum dicetak sebagai HTML
- Unggahan hanya JPEG/PNG/WebP, maksimal 2 MB — SVG ditolak
- Pembatasan percobaan: login 5×, register/lupa sandi/reset sandi 6×, komentar 10× per menit
- `composer audit --locked` bersih, Pint rapi

---

## 🧰 Perintah favorit

```bash
php artisan test          # jalankan seluruh tes
vendor/bin/pest           # alias tes
vendor/bin/pint --dirty   # rapikan file yang berubah
composer audit --locked   # cek kerentanan dependensi
composer dev              # server + queue + Vite sekaligus
npm run build             # aset produksi
```

---

## 🗂️ Struktur

```text
app/
├── Http/Controllers/
│   ├── Auth/          # masuk, daftar, sandi, verifikasi
│   ├── Cms/           # artikel, review, komentar, analitik, dll.
│   ├── Profile/       # profil pengguna
│   └── PublicSite/    # beranda, artikel, kategori, penulis, RSS
├── Http/Middleware/EnsureUserIsAdmin.php
└── Models/            # Post, Category, Comment, User, StaticPage, SiteSetting
resources/views/
├── articles/  auth/  categories/  cms/  posts/  static-pages/
└── layouts/   # app, public, sidebar, topbar, guest
database/seeders/      # data awal + artikel contoh
```

---

## 🚧 Masih di luar sakelar

- Form newsletter di beranda baru tampilan, belum memproses data
- Pencatatan trafik sungguhan belum ada
- Pemilihan artikel unggulan manual belum tersedia — beranda mengambil 10 artikel `publish` terbaru

---

<div align="center">

Dibuat untuk belajar, dibebaskan untuk dimodifikasi. 📚

**BacaKuy** · Laravel 12 · MySQL 8.4 · Tailwind CSS

</div>
