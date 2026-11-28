<?php

// Tag pembuka PHP, wajib di setiap file PHP

// Namespace = "alamat lengkap" file ini di dalam project Laravel.

namespace App\Models;

// Import kelas dasar Model. Semua model harus turunan (extends) dari ini.
use Illuminate\Database\Eloquent\Model;
// Import HasMany = jenis relasi "satu kategori punya banyak post".
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

// Deklarasi class Category yang mewarisi Model bawaan Laravel.
class Category extends Model
{
    // $fillable = daftar kolom yang BOLEH diisi lewat Category::create() / fill().
    // Kolom di luar daftar ini akan DIABAIKAN (tidak ikut tersimpan).
    protected $fillable = [
        'name',   // nama kategori, contoh: "Tutorial"
        'slug',   // versi nama untuk URL, contoh: "tutorial"
    ];

    // RELASI: satu kategori PUNYA BANYAK post.
    // hasMany(Post::class) artinya: Laravel akan mencari kolom category_id
    // di tabel posts untuk mengumpulkan semua post milik kategori ini.
    // Return type : HasMany agar diakui sebagai relasi Eloquent.
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /**
     * Artikel publish terbaru yang punya gambar, dipakai sebagai sampul kanal.
     */
    public function latestPublishedImagePost(): HasOne
    {
        return $this->hasOne(Post::class)
            ->where('status', 'publish')
            ->whereNotNull('image')
            ->latest('published_at');
    }

    // Contoh pemakaian:
    // $category = Category::find(1);
    // foreach ($category->posts as $post) {
    //     echo $post->title;   // -> semua judul post dalam kategori 1
    // }
}
