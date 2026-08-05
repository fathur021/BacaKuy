<?php

// Tag pembuka PHP, wajib di setiap file PHP

// Namespace = "alamat lengkap" file ini di dalam project Laravel.
// Semua model harus memakai App\Models sesuai lokasi foldernya (app/Models).

namespace App\Models;

// Import PostFactory, dipakai oleh trait HasFactory supaya model tahu factory
// mana yang digunakan (untuk membuat data post percobaan).
use Database\Factories\PostFactory;
// Import trait HasFactory, memberi "kemampuan" Post::factory() ke model ini.
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Import kelas dasar Model. Semua model di Laravel harus turunan (extends) dari ini.
use Illuminate\Database\Eloquent\Model;
// Import BelongsTo = jenis relasi "post milik satu kategori" (sisi kebalikan dari hasMany).
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Deklarasi class Post yang mewarisi Model bawaan Laravel.
class Post extends Model
{
    // Memakai trait HasFactory -> model bisa dipanggil Post::factory()
    // untuk menghasilkan data dummy saat testing atau seed.
    // PHPDoc di atasnya memberitahu IDE bahwa factory yang dipakai adalah PostFactory.
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    // $fillable = daftar kolom yang BOLEH diisi lewat Post::create() / $post->update().
    // Kolom selain daftar ini akan DIABAIKAN (tidak ikut tersimpan).
    // Ini bentuk pengamanan Laravel dari mass assignment.
    protected $fillable = [
        // >>> [TAMBAH] id pemilik post ini
        'user_id',
        // <<< [TAMBAH]
        'title',          // kolom judul post
        'slug',           // versi judul untuk URL, contoh "cara-belajar-laravel"
        'content',        // isi konten post
        'image',          // nama file gambar post
        'status',         // status post: "draft" atau "publish"
        'published_at',   // tanggal post dipublish (boleh kosong)
        'category_id',    // id kategori yang menaungi post ini (kunci relasi)
    ];

    // casts() = memberitahu Laravel cara membaca kolom dari database
    // menjadi tipe data PHP tertentu saat diakses.
    // 'published_at' => 'datetime' -> kolom itu otomatis menjadi objek Carbon
    // (tanggal pintar), jadi bisa dipakai seperti $post->published_at->format('d M Y').
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    // RELASI: satu post MILIK satu kategori.
    // belongsTo(Category::class) artinya: Post punya kolom category_id
    // yang menunjuk ke id pada tabel categories.
    // Return type : BelongsTo agar Laravel (dan IDE) mengenalinya sebagai relasi.
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // >>> [TAMBAH] RELASI: post MILIK satu user (penulis)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    // <<< [TAMBAH]

    // Contoh pemakaian:
    // $post = Post::find(1);
    // echo $post->category->name;   // -> nama kategori dari post id 1
}
