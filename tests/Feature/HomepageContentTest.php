<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\DemoArticleSeeder;
use Illuminate\Support\Str;

function buatArtikelBeranda(int $jumlah, string $awalanJudul, string $namaPenulis): void
{
    $penulis = User::factory()->create(['name' => $namaPenulis]);
    $kategori = Category::create(['name' => 'Ekonomi', 'slug' => 'ekonomi']);

    collect(range(1, $jumlah))->each(function (int $urutan) use ($penulis, $kategori, $awalanJudul): void {
        Post::create([
            'user_id' => $penulis->id,
            'category_id' => $kategori->id,
            'title' => "{$awalanJudul} {$urutan}",
            'slug' => Str::slug("{$awalanJudul} {$urutan}"),
            'content' => '<p>Isi artikel singkat untuk pengujian.</p>',
            'status' => 'publish',
            'published_at' => now()->subMinutes($urutan),
        ]);
    });
}

it('mengisi seluruh rubrik beranda dari artikel yang diterbitkan', function () {
    buatArtikelBeranda(10, 'Judul Artikel', 'Penulis Nyata');

    $this->get('/')
        ->assertSuccessful()
        ->assertSee('Ekonomi')
        ->assertSee('Penulis Nyata')
        ->assertSee('Judul Artikel 1')
        ->assertSee('Judul Artikel 8')
        ->assertSee('Judul Artikel 9')
        ->assertSee('Judul Artikel 10')
        ->assertDontSee('Infrastruktur & Poros Logistik Nasional')
        ->assertDontSee('Edisi Cetak No. 14.892/XXIV')
        ->assertDontSee('6 Min Baca')
        ->assertDontSee('Poin Kunci')
        ->assertDontSee('Guru Besar Ekonomi Pembangunan')
        ->assertDontSee('2.28%')
        ->assertDontSee('7,741.2');
});

it('menampilkan kilas berita dari artikel terbaru', function () {
    buatArtikelBeranda(1, 'Kilas Terbaru', 'Penulis Kilas');

    $this->get('/')
        ->assertSuccessful()
        ->assertSee('Kilas Berita:')
        ->assertSee('Kilas Terbaru 1')
        ->assertSee(route('articles.show', Post::first()), false);
});

it('menampilkan tanggal edisi dalam bahasa Indonesia', function () {
    buatArtikelBeranda(1, 'Artikel Hari Ini', 'Penulis Tanggal');

    $tanggalIndonesia = now()->locale('id')->translatedFormat('l, d F Y');
    $tanggalInggris = now()->locale('en')->translatedFormat('l, d F Y');

    $this->get('/')
        ->assertSuccessful()
        ->assertSee($tanggalIndonesia)
        ->assertDontSee($tanggalInggris);
});

it('memakai gambar cadangan yang tersimpan lokal', function () {
    buatArtikelBeranda(1, 'Artikel Tanpa Gambar', 'Penulis Gambar');

    $this->get('/')
        ->assertSuccessful()
        ->assertSee(asset('images/article-placeholder.svg'), false)
        ->assertDontSee('lh3.googleusercontent.com');
});

it('memakai sampul artikel publish pada kartu kanal pilihan', function () {
    $penulis = User::factory()->create();
    $kategori = Category::create(['name' => 'Teknologi', 'slug' => 'teknologi']);

    Post::create([
        'user_id' => $penulis->id,
        'category_id' => $kategori->id,
        'title' => 'Artikel Bersampul',
        'slug' => 'artikel-bersampul',
        'content' => '<p>Isi artikel bersampul.</p>',
        'image' => 'posts/sampul-kanal.jpg',
        'status' => 'publish',
        'published_at' => now(),
    ]);

    $this->get('/')
        ->assertSuccessful()
        ->assertSee(asset('storage/posts/sampul-kanal.jpg'), false);
});

it('menyediakan artikel contoh untuk mengisi rubrik beranda', function () {
    User::factory()->admin()->create();
    Category::create(['name' => 'Teknologi', 'slug' => 'teknologi']);

    $this->seed(DemoArticleSeeder::class);

    expect(Post::where('status', 'publish')->count())->toBe(7);

    $this->get('/')
        ->assertSuccessful()
        ->assertSee('Contoh Investigasi')
        ->assertSee('Contoh Opini')
        ->assertSee('Contoh Deep Dive');
});

it('tidak menampilkan kuota dan tombol palsu di CMS', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('cms.media'))
        ->assertSuccessful()
        ->assertSee(route('posts.create'), false)
        ->assertDontSee('517.6 GB')
        ->assertDontSee('482.4 GB')
        ->assertDontSee('Lihat Semua');

    $this->actingAs($admin)
        ->get(route('reviews.index'))
        ->assertSuccessful()
        ->assertDontSee('Filter Antrean');
});
