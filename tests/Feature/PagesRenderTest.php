<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;

function contohRedaksi(): array
{
    $user = User::factory()->admin()->create();
    $category = Category::create([
        'name' => 'Ekonomi',
        'slug' => 'ekonomi',
    ]);

    $published = Post::create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'title' => 'Laporan Utama BacaKuy',
        'slug' => 'laporan-utama-bacakuy',
        'content' => '<p>Isi laporan utama untuk pengujian tampilan.</p>',
        'status' => 'publish',
        'published_at' => now(),
    ]);

    $draft = Post::create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'title' => 'Draf Redaksi',
        'slug' => 'draf-redaksi',
        'content' => 'Isi draf yang menunggu tinjauan.',
        'status' => 'draft',
    ]);

    return compact('user', 'category', 'published', 'draft');
}

it('menampilkan halaman publik tanpa login', function (string $path) {
    $this->get($path)->assertSuccessful();
})->with([
    'beranda' => '/',
    'pencarian' => '/search',
    'feed' => '/feed',
    'masuk' => '/login',
    'daftar' => '/register',
]);

it('menampilkan halaman artikel, kategori, dan penulis', function () {
    $data = contohRedaksi();

    $this->get(route('articles.show', $data['published']))->assertSuccessful();
    $this->get(route('categories.show', $data['category']))->assertSuccessful();
    $this->get(route('authors.show', $data['user']))->assertSuccessful();
    $this->get(route('search', ['q' => 'Laporan']))->assertSuccessful()
        ->assertSee('Laporan Utama BacaKuy');
});

it('menampilkan seluruh halaman CMS setelah login', function (string $path) {
    $data = contohRedaksi();

    $path = str_replace(
        ['{published}', '{category}'],
        [(string) $data['published']->id, (string) $data['category']->id],
        $path,
    );

    $this->actingAs($data['user'])
        ->get($path)
        ->assertSuccessful();
})->with([
    'dashboard' => '/dashboard',
    'daftar artikel' => '/posts',
    'tulis artikel' => '/posts/create',
    'pratinjau artikel' => '/posts/{published}',
    'sunting artikel' => '/posts/{published}/edit',
    'daftar kategori' => '/categories',
    'tambah kategori' => '/categories/create',
    'sunting kategori' => '/categories/{category}/edit',
    'review redaksi' => '/reviews',
    'tagar' => '/tags',
    'pustaka media' => '/media',
    'manajemen tim' => '/team',
    'analisis trafik' => '/analytics',
    'komentar' => '/comments',
    'pengaturan portal' => '/settings',
    'halaman statis' => '/pages',
    'tambah halaman statis' => '/pages/create',
    'profil' => '/profile',
]);

it('memakai kategori dari database pada navigasi halaman publik', function () {
    $data = contohRedaksi();

    $this->get(route('articles.show', $data['published']))
        ->assertSuccessful()
        ->assertSee('Ekonomi')
        ->assertSee(route('categories.show', $data['category']), false)
        ->assertDontSee(url('/#kategori'), false);

    $this->get(route('authors.show', $data['user']))
        ->assertSuccessful()
        ->assertSee('Ekonomi')
        ->assertDontSee(url('/#kategori'), false);
});

it('menolak artikel draft untuk publik', function () {
    $data = contohRedaksi();

    $this->get(route('articles.show', $data['draft']))->assertNotFound();
});

it('menyetujui draf dari halaman review', function () {
    $data = contohRedaksi();

    $this->actingAs($data['user'])
        ->patch(route('reviews.approve', $data['draft']))
        ->assertRedirect();

    expect($data['draft']->fresh()->status)->toBe('publish')
        ->and($data['draft']->fresh()->published_at)->not->toBeNull();
});
