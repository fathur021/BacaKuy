<?php

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

it('menolak pembaca dari seluruh halaman CMS', function (string $path) {
    $pembaca = User::factory()->create();

    $this->actingAs($pembaca)
        ->get($path)
        ->assertForbidden();
})->with([
    'dashboard' => '/dashboard',
    'daftar artikel' => '/posts',
    'daftar kategori' => '/categories',
    'review redaksi' => '/reviews',
    'tagar' => '/tags',
    'pustaka media' => '/media',
    'manajemen tim' => '/team',
    'analisis trafik' => '/analytics',
    'komentar' => '/comments',
    'pengaturan portal' => '/settings',
    'halaman statis' => '/pages',
]);

it('menolak pembaca saat mengubah peran', function () {
    $pembaca = User::factory()->create();
    $target = User::factory()->create();

    $this->actingAs($pembaca)
        ->patch(route('cms.team.role', $target), ['role' => 'admin'])
        ->assertForbidden();

    expect($target->fresh()->role)->toBe('pembaca');
});

it('mengarahkan tamu ke halaman masuk saat membuka CMS', function (string $path) {
    $this->get($path)->assertRedirect(route('login'));
})->with([
    'dashboard' => '/dashboard',
    'komentar' => '/comments',
]);

it('menampilkan tautan sesuai peran di halaman publik', function () {
    $admin = User::factory()->admin()->create();
    $pembaca = User::factory()->create();

    $this->actingAs($admin)
        ->get('/')
        ->assertSee(route('dashboard'), false);

    $this->actingAs($pembaca)
        ->get('/')
        ->assertSee('Profil Saya')
        ->assertDontSee(route('dashboard'), false);
});

it('memungkinkan admin mengubah peran anggota lain', function () {
    $admin = User::factory()->admin()->create();
    $pembaca = User::factory()->create();

    $this->actingAs($admin)
        ->patch(route('cms.team.role', $pembaca), ['role' => 'admin'])
        ->assertRedirect();

    expect($pembaca->fresh()->isAdmin())->toBeTrue();

    $this->patch(route('cms.team.role', $pembaca), ['role' => 'pembaca'])
        ->assertRedirect();

    expect($pembaca->fresh()->isAdmin())->toBeFalse();
});

it('menolak peran yang tidak dikenal', function () {
    $admin = User::factory()->admin()->create();
    $pembaca = User::factory()->create();

    $this->actingAs($admin)
        ->patch(route('cms.team.role', $pembaca), ['role' => 'redaksi'])
        ->assertSessionHasErrors('role');

    expect($pembaca->fresh()->role)->toBe('pembaca');
});

it('melarang admin menurunkan peran diri sendiri', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->patch(route('cms.team.role', $admin), ['role' => 'pembaca'])
        ->assertSessionHasErrors('role');

    expect($admin->fresh()->isAdmin())->toBeTrue();
});

it('memungkinkan admin menambah anggota baru', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('cms.team.store'), [
            'name' => 'Anggota Baru',
            'email' => 'anggota-baru@bacakuy.test',
            'role' => 'pembaca',
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
        ])
        ->assertRedirect(route('cms.team'));

    $anggota = User::where('email', 'anggota-baru@bacakuy.test')->firstOrFail();

    expect($anggota->name)->toBe('Anggota Baru')
        ->and($anggota->role)->toBe('pembaca')
        ->and($anggota->isAdmin())->toBeFalse();
});

it('menolak anggota baru dengan data yang tidak valid', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('cms.team.store'), [
            'name' => 'Surel Kembar',
            'email' => $admin->email,
            'role' => 'admin',
            'password' => 'pendek',
            'password_confirmation' => 'beda',
        ])
        ->assertSessionHasErrors(['email', 'password']);

    expect(User::count())->toBe(1);
});

it('menampilkan jumlah antrean di notifikasi CMS', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::create(['name' => 'Notifikasi', 'slug' => 'notifikasi']);

    $published = Post::create([
        'user_id' => $admin->id,
        'category_id' => $category->id,
        'title' => 'Artikel untuk Notifikasi',
        'slug' => 'artikel-untuk-notifikasi',
        'content' => 'Isi artikel.',
        'status' => 'publish',
        'published_at' => now(),
    ]);

    Post::create([
        'user_id' => $admin->id,
        'category_id' => $category->id,
        'title' => 'Draf untuk Notifikasi',
        'slug' => 'draf-untuk-notifikasi',
        'content' => 'Isi draf.',
        'status' => 'draft',
    ]);

    Comment::factory()->pending()->create(['post_id' => $published->id]);

    $this->actingAs($admin)
        ->get(route('cms.team'))
        ->assertSuccessful()
        ->assertSee('Notifikasi Redaksi')
        ->assertSee('Komentar menunggu moderasi')
        ->assertSee('Draf menunggu tinjauan')
        ->assertSee('aria-label="Notifikasi"', false);
});
