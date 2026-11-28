<?php

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Routing\Middleware\ThrottleRequests;

beforeEach(function () {
    $this->withoutMiddleware(ThrottleRequests::class);
});

function buatPostBerkomentar(): array
{
    $user = User::factory()->admin()->create();
    $category = Category::create([
        'name' => 'Komentar',
        'slug' => 'komentar',
    ]);
    $post = Post::create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'title' => 'Artikel untuk Uji Komentar',
        'slug' => 'artikel-untuk-uji-komentar',
        'content' => '<p>Isi artikel uji komentar.</p>',
        'status' => 'publish',
        'published_at' => now(),
    ]);

    return compact('user', 'post');
}

it('menampilkan form komentar lengkap untuk tamu', function () {
    $data = buatPostBerkomentar();

    $this->get(route('articles.show', $data['post']))
        ->assertSuccessful()
        ->assertSee('Kirim Komentar')
        ->assertSee('name="guest_name"', false)
        ->assertSee('name="guest_email"', false)
        ->assertSee('Nama dan surel hanya dipakai redaksi')
        ->assertDontSee('Masuk untuk berkomentar');
});

it('menyimpan komentar tamu sebagai draf moderasi', function () {
    $data = buatPostBerkomentar();

    $this->post(route('comments.store', $data['post']), [
        'guest_name' => 'Nadia Tamu',
        'guest_email' => 'nadia@contoh.test',
        'body' => 'Komentar dari pembaca tamu',
    ])->assertRedirect();

    $comment = Comment::firstOrFail();

    expect($comment->status)->toBe('pending')
        ->and($comment->user_id)->toBeNull()
        ->and($comment->guest_name)->toBe('Nadia Tamu')
        ->and($comment->guest_email)->toBe('nadia@contoh.test')
        ->and($comment->authorName())->toBe('Nadia Tamu')
        ->and($comment->authorEmail())->toBe('nadia@contoh.test')
        ->and($comment->isGuest())->toBeTrue();

    $this->get(route('articles.show', $data['post']))
        ->assertSee('role="status"', false)
        ->assertSee('Komentar terkirim dan menunggu moderasi redaksi.')
        ->assertDontSee('Komentar dari pembaca tamu')
        ->assertDontSee('nadia@contoh.test');
});

it('menolak komentar tamu tanpa nama dan surel', function () {
    $data = buatPostBerkomentar();

    $this->post(route('comments.store', $data['post']), [
        'body' => 'Komentar tanpa identitas',
    ])->assertSessionHasErrors(['guest_name', 'guest_email']);

    expect(Comment::count())->toBe(0);
});

it('menolak surel tamu yang tidak valid', function () {
    $data = buatPostBerkomentar();

    $this->post(route('comments.store', $data['post']), [
        'guest_name' => 'Nadia Tamu',
        'guest_email' => 'bukan-surel',
        'body' => 'Komentar dengan surel salah',
    ])->assertSessionHasErrors('guest_email');

    expect(Comment::count())->toBe(0);
});

it('menolak komentar yang mengisi kolom honeypot', function () {
    $data = buatPostBerkomentar();

    $this->post(route('comments.store', $data['post']), [
        'guest_name' => 'Nadia Tamu',
        'guest_email' => 'nadia@contoh.test',
        'body' => 'Komentar dari spammer',
        'website' => 'https://spam.test',
    ])->assertSessionHasErrors('website');

    expect(Comment::count())->toBe(0);
});

it('menolak isi komentar yang tidak valid', function (string $body) {
    $data = buatPostBerkomentar();

    $this->post(route('comments.store', $data['post']), [
        'guest_name' => 'Nadia Tamu',
        'guest_email' => 'nadia@contoh.test',
        'body' => $body,
    ])->assertSessionHasErrors('body');

    expect(Comment::count())->toBe(0);
})->with([
    'kosong' => '',
    'terlalu panjang' => str_repeat('a', 1001),
]);

it('menyimpan komentar akun tanpa data tamu', function () {
    $data = buatPostBerkomentar();

    $this->actingAs($data['user'])
        ->post(route('comments.store', $data['post']), [
            'guest_name' => 'Nama Palu',
            'guest_email' => 'palu@contoh.test',
            'body' => 'Komentar dari akun terdaftar',
        ])
        ->assertRedirect();

    $comment = Comment::firstOrFail();

    expect($comment->status)->toBe('pending')
        ->and($comment->user_id)->toBe($data['user']->id)
        ->and($comment->guest_name)->toBeNull()
        ->and($comment->guest_email)->toBeNull()
        ->and($comment->isGuest())->toBeFalse()
        ->and($comment->authorName())->toBe($data['user']->name);
});

it('hanya menampilkan komentar yang sudah disetujui', function () {
    $data = buatPostBerkomentar();

    Comment::factory()->create([
        'post_id' => $data['post']->id,
        'user_id' => $data['user']->id,
        'body' => 'Komentar sudah disetujui',
    ]);

    Comment::factory()->guest()->pending()->create([
        'post_id' => $data['post']->id,
        'body' => 'Komentar masih menunggu',
    ]);

    $this->get(route('articles.show', $data['post']))
        ->assertSee('Komentar sudah disetujui')
        ->assertDontSee('Komentar masih menunggu');
});

it('menampilkan nama tamu tanpa surel di halaman artikel', function () {
    $data = buatPostBerkomentar();

    Comment::factory()->guest()->create([
        'post_id' => $data['post']->id,
        'body' => 'Tanggapan tamu yang disetujui',
        'guest_name' => 'Aris Pembaca',
        'guest_email' => 'aris@contoh.test',
    ]);

    $this->get(route('articles.show', $data['post']))
        ->assertSuccessful()
        ->assertSee('Aris Pembaca')
        ->assertSee('Tanggapan tamu yang disetujui')
        ->assertDontSee('aris@contoh.test');
});

it('menampilkan antrean tamu beserta surel di CMS', function () {
    $data = buatPostBerkomentar();

    Comment::factory()->guest()->pending()->create([
        'post_id' => $data['post']->id,
        'body' => 'Tanggapan tamu untuk redaksi',
        'guest_name' => 'Budi Tamu',
        'guest_email' => 'budi@contoh.test',
    ]);

    $this->actingAs($data['user'])
        ->get(route('cms.comments'))
        ->assertSuccessful()
        ->assertSee('Budi Tamu')
        ->assertSee('budi@contoh.test')
        ->assertSee('Tamu');
});

it('menyaring komentar di CMS berdasarkan status', function () {
    $data = buatPostBerkomentar();

    Comment::factory()->pending()->create([
        'post_id' => $data['post']->id,
        'user_id' => $data['user']->id,
        'body' => 'Komentar menunggu untuk disaring',
    ]);

    Comment::factory()->create([
        'post_id' => $data['post']->id,
        'user_id' => $data['user']->id,
        'body' => 'Komentar disetujui untuk disaring',
    ]);

    Comment::factory()->rejected()->create([
        'post_id' => $data['post']->id,
        'user_id' => $data['user']->id,
        'body' => 'Komentar ditolak untuk disaring',
    ]);

    $this->actingAs($data['user'])
        ->get(route('cms.comments'))
        ->assertSuccessful()
        ->assertSee('Komentar menunggu untuk disaring')
        ->assertSee('Komentar disetujui untuk disaring')
        ->assertSee('Komentar ditolak untuk disaring');

    $this->get(route('cms.comments', ['status' => 'approved']))
        ->assertSuccessful()
        ->assertSee('Komentar disetujui untuk disaring')
        ->assertDontSee('Komentar menunggu untuk disaring')
        ->assertDontSee('Komentar ditolak untuk disaring');

    $this->get(route('cms.comments', ['status' => 'rejected']))
        ->assertSuccessful()
        ->assertSee('Komentar ditolak untuk disaring')
        ->assertDontSee('Komentar disetujui untuk disaring');
});

it('menyetujui dan menolak komentar dari CMS', function () {
    $data = buatPostBerkomentar();

    $disetujui = Comment::factory()->guest()->pending()->create([
        'post_id' => $data['post']->id,
        'body' => 'Tanggapan tamu yang layak tayang',
        'guest_name' => 'Sari Pembaca',
        'guest_email' => 'sari@contoh.test',
    ]);

    $ditolak = Comment::factory()->pending()->create([
        'post_id' => $data['post']->id,
        'user_id' => $data['user']->id,
        'body' => 'Tanggapan yang ditolak',
    ]);

    $this->actingAs($data['user'])
        ->get(route('cms.comments'))
        ->assertSuccessful()
        ->assertSee('Tanggapan tamu yang layak tayang')
        ->assertSee('sari@contoh.test');

    $this->patch(route('cms.comments.approve', $disetujui))->assertRedirect();
    expect($disetujui->fresh()->status)->toBe('approved');

    $this->patch(route('cms.comments.reject', $ditolak))->assertRedirect();
    expect($ditolak->fresh()->status)->toBe('rejected');

    $this->get(route('cms.comments'))
        ->assertSee('Tanggapan tamu yang layak tayang')
        ->assertSee('Tanggapan yang ditolak')
        ->assertSee('Disetujui')
        ->assertSee('Ditolak');

    $this->get(route('articles.show', $data['post']))
        ->assertSee('Sari Pembaca')
        ->assertSee('Tanggapan tamu yang layak tayang')
        ->assertDontSee('sari@contoh.test')
        ->assertDontSee('Tanggapan yang ditolak');
});
