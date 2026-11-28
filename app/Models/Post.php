<?php

// Tag pembuka PHP, wajib di setiap file PHP

// Namespace = "alamat lengkap" file ini di dalam project Laravel.
// Semua model harus memakai App\Models sesuai lokasi foldernya (app/Models).

namespace App\Models;

// Import PostFactory, dipakai oleh trait HasFactory supaya model tahu factory
// mana yang digunakan (untuk membuat data post percobaan).
use Database\Factories\PostFactory;
// Import trait HasFactory, memberi "kemampuan" Post::factory() ke model ini.
use DOMDocument;
// Import kelas dasar Model. Semua model di Laravel harus turunan (extends) dari ini.
use DOMElement;
// Import BelongsTo = jenis relasi "post milik satu kategori" (sisi kebalikan dari hasMany).
use DOMNode;
use DOMText;
use DOMXPath;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

// Deklarasi class Post yang mewarisi Model bawaan Laravel.
class Post extends Model
{
    // Memakai trait HasFactory -> model bisa dipanggil Post::factory()
    // untuk menghasilkan data dummy saat testing atau seed.
    // PHPDoc di atasnya memberitahu IDE bahwa factory yang dipakai adalah PostFactory.
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    /** @var list<string> Tag HTML yang boleh tetap ada pada isi artikel. */
    private const TAG_ARTIKEL_DI_IJINKAN = [
        'a', 'b', 'blockquote', 'br', 'code', 'em', 'figcaption', 'figure',
        'h2', 'h3', 'h4', 'hr', 'i', 'img', 'li', 'ol', 'p', 'pre',
        's', 'span', 'strong', 'table', 'tbody', 'td', 'th', 'thead', 'tr', 'u', 'ul',
    ];

    /** @var list<string> Tag yang dibuang beserta isinya. */
    private const TAG_ARTIKEL_DIHAPUS = [
        'base', 'button', 'embed', 'form', 'iframe', 'input', 'link', 'meta',
        'noscript', 'object', 'script', 'style', 'svg', 'template',
    ];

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

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Perkiraan lama baca berdasarkan jumlah kata isi artikel.
     */
    public function readingMinutes(): int
    {
        $jumlahKata = Str::wordCount(Str::squish(strip_tags($this->content ?? '')));

        return max(1, (int) ceil($jumlahKata / 200));
    }

    /**
     * Isi artikel yang sudah dibersihkan sebelum ditampilkan sebagai HTML.
     */
    public function safeContent(): string
    {
        $dokumen = new DOMDocument;
        $pengaturanSebelumnya = libxml_use_internal_errors(true);
        $dokumen->loadHTML('<?xml encoding="UTF-8"?><div id="isi-artikel">'.($this->content ?? '').'</div>', LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($pengaturanSebelumnya);

        $simpulAkar = (new DOMXPath($dokumen))->query('//div[@id="isi-artikel"]')?->item(0);

        if (! $simpulAkar) {
            return e($this->content ?? '');
        }

        $this->bersihkanSimpul($simpulAkar);

        $html = '';

        foreach ($simpulAkar->childNodes as $anak) {
            $html .= $dokumen->saveHTML($anak);
        }

        return $html;
    }

    /**
     * Hapus tag dan atribut yang tidak diizinkan dari isi artikel.
     */
    private function bersihkanSimpul(DOMNode $simpul): void
    {
        foreach (iterator_to_array($simpul->childNodes) as $anak) {
            if ($anak instanceof DOMElement) {
                if (! in_array(strtolower($anak->tagName), self::TAG_ARTIKEL_DI_IJINKAN, true)) {
                    if (in_array(strtolower($anak->tagName), self::TAG_ARTIKEL_DIHAPUS, true)) {
                        $simpul->removeChild($anak);

                        continue;
                    }

                    $this->bersihkanSimpul($anak);

                    while ($anak->firstChild) {
                        $simpul->insertBefore($anak->firstChild, $anak);
                    }

                    $simpul->removeChild($anak);

                    continue;
                }

                foreach (iterator_to_array($anak->attributes) as $atribut) {
                    if (! $this->atributDiijinkan($anak, $atribut->name, $atribut->value)) {
                        $anak->removeAttribute($atribut->name);
                    }
                }

                $this->bersihkanSimpul($anak);

                continue;
            }

            if (! $anak instanceof DOMText) {
                $simpul->removeChild($anak);
            }
        }
    }

    private function atributDiijinkan(DOMElement $elemen, string $nama, string $nilai): bool
    {
        $nama = strtolower($nama);
        $tag = strtolower($elemen->tagName);

        if ($tag === 'a' && $nama === 'href') {
            return $this->urlAman($nilai);
        }

        if ($tag === 'img' && in_array($nama, ['src', 'alt'], true)) {
            return $nama === 'alt' || $this->urlAman($nilai);
        }

        return false;
    }

    private function urlAman(string $nilai): bool
    {
        $nilai = trim($nilai);

        if ($nilai === '' || str_starts_with($nilai, '//') || str_contains($nilai, '\\')) {
            return false;
        }

        return str_starts_with($nilai, '/')
            || str_starts_with(strtolower($nilai), 'http://')
            || str_starts_with(strtolower($nilai), 'https://');
    }

    // Contoh pemakaian:
    // $post = Post::find(1);
    // echo $post->category->name;   // -> nama kategori dari post id 1
}
