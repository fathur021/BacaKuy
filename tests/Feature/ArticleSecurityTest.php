<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function buatPostUntukKeamanan(array $isi): Post
{
    $admin = User::factory()->admin()->create();

    $kategori = Category::create([
        'name' => 'Keamanan',
        'slug' => 'keamanan',
    ]);

    return Post::create([
        'user_id' => $admin->id,
        'category_id' => $kategori->id,
        'title' => 'Artikel Uji Keamanan',
        'slug' => 'artikel-uji-keamanan',
        'content' => $isi['content'],
        'status' => 'publish',
        'published_at' => now(),
    ]);
}

it('membuang skrip dan atribut berbahaya dari isi artikel', function () {
    $post = buatPostUntukKeamanan([
        'content' => '<p>Isi aman</p><script>alert(1)</script>'
            .'<img src="/gambar.png" onerror="alert(2)">'
            .'<a href="javascript:alert(3)">Tautan berbahaya</a>'
            .'<a href="https://example.com">Tautan aman</a>',
    ]);

    $html = $post->safeContent();

    expect($html)
        ->toContain('<p>Isi aman</p>')
        ->toContain('href="https://example.com"')
        ->not->toContain('<script>')
        ->not->toContain('alert(1)')
        ->not->toContain('onerror')
        ->not->toContain('javascript:');
});

it('tetap menyimpan teks dari tag pembungkus yang tidak diizinkan', function () {
    $post = buatPostUntukKeamanan([
        'content' => '<div>Teks pembungkus <b>ditebalkan</b></div><script>alert(1)</script>',
    ]);

    $html = $post->safeContent();

    expect($html)
        ->toContain('Teks pembungkus')
        ->toContain('<b>ditebalkan</b>')
        ->not->toContain('<div')
        ->not->toContain('<script>');
});

it('menampilkan isi artikel yang sudah dibersihkan pada halaman artikel', function () {
    $post = buatPostUntukKeamanan([
        'content' => '<p>Halo pembaca</p><script>alert("xss")</script>',
    ]);

    $this->get(route('articles.show', $post))
        ->assertSuccessful()
        ->assertSee('Halo pembaca', false)
        ->assertDontSee('alert("xss")', false)
        ->assertDontSee('<script>', false);
});

it('menolak unggahan SVG pada artikel', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $kategori = Category::create(['name' => 'Keamanan', 'slug' => 'keamanan']);
    $berkas = UploadedFile::fake()->create('banner.svg', 1, 'image/svg+xml');

    $this->actingAs($admin)
        ->post(route('posts.store'), [
            'title' => 'Artikel Unggahan SVG',
            'content' => '<p>Isi artikel.</p>',
            'status' => 'publish',
            'category_id' => $kategori->id,
            'image' => $berkas,
        ])
        ->assertSessionHasErrors('image');

    expect(Post::count())->toBe(0);

    Storage::disk('public')->assertMissing('posts/'.$berkas->hashName());
});

it('menerima unggahan PNG pada artikel', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $kategori = Category::create(['name' => 'Keamanan', 'slug' => 'keamanan']);

    $this->actingAs($admin)
        ->post(route('posts.store'), [
            'title' => 'Artikel Unggahan PNG',
            'content' => '<p>Isi artikel.</p>',
            'status' => 'publish',
            'category_id' => $kategori->id,
            'image' => UploadedFile::fake()->image('banner.png'),
        ])
        ->assertRedirect(route('posts.index'));

    $post = Post::firstOrFail();

    expect($post->image)->toContain('posts/');

    Storage::disk('public')->assertExists($post->image);
});

it('membatasi percobaan pendaftaran berulang', function () {
    $response = null;

    for ($percobaan = 0; $percobaan < 7; $percobaan++) {
        $response = $this->post(route('register'), [
            'email' => 'pembaca-uji@example.com',
            'password' => 'kata-sandi-yang-aman',
            'password_confirmation' => 'kata-sandi-yang-aman',
        ]);
    }

    $response->assertTooManyRequests();
});
