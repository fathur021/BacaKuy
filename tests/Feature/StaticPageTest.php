<?php

use App\Models\StaticPage;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
});

it('menampilkan halaman statis dari database', function () {
    StaticPage::factory()->published()->create([
        'title' => 'Tentang BacaKuy',
        'slug' => 'tentang-bacakuy',
    ]);
    StaticPage::factory()->create([
        'title' => 'Draf Kebijakan',
        'slug' => 'draf-kebijakan',
    ]);

    $this->actingAs($this->admin)
        ->get(route('cms.pages'))
        ->assertSuccessful()
        ->assertSee('Tentang BacaKuy')
        ->assertSee('tentang-bacakuy')
        ->assertSee('Terbit')
        ->assertSee('Draf Kebijakan')
        ->assertSee('Draf');
});

it('menambah halaman statis baru', function () {
    $this->actingAs($this->admin)
        ->post(route('cms.pages.store'), [
            'title' => 'Pedoman Redaksi',
            'location' => 'Institusi Redaksi',
            'status' => 'publish',
            'body' => 'Pedoman pemberitaan BacaKuy.',
        ])
        ->assertRedirect(route('cms.pages'));

    $page = StaticPage::firstOrFail();

    expect($page->slug)->toBe('pedoman-redaksi')
        ->and($page->status)->toBe('publish')
        ->and($page->body)->toBe('Pedoman pemberitaan BacaKuy.');
});

it('menolak judul halaman yang sudah digunakan', function () {
    StaticPage::factory()->create(['title' => 'Kontak Kami', 'slug' => 'kontak-kami']);

    $this->actingAs($this->admin)
        ->post(route('cms.pages.store'), [
            'title' => 'Kontak Kami',
            'location' => 'Layanan Publik',
            'status' => 'draft',
        ])
        ->assertSessionHasErrors('title');

    expect(StaticPage::count())->toBe(1);
});

it('menyunting dan menghapus halaman statis', function () {
    $page = StaticPage::factory()->create(['title' => 'Kebijakan Lama', 'slug' => 'kebijakan-lama']);

    $this->actingAs($this->admin)
        ->patch(route('cms.pages.update', $page), [
            'title' => 'Kebijakan Baru',
            'location' => 'Legalitas',
            'status' => 'publish',
            'body' => 'Isi kebijakan terbaru.',
        ])
        ->assertRedirect(route('cms.pages'));

    expect($page->fresh()->slug)->toBe('kebijakan-baru')
        ->and($page->fresh()->status)->toBe('publish');

    $this->delete(route('cms.pages.destroy', $page))
        ->assertRedirect(route('cms.pages'));

    expect(StaticPage::count())->toBe(0);
});

it('menolak pembaca mengelola halaman statis', function () {
    $pembaca = User::factory()->create();

    $this->actingAs($pembaca)
        ->get(route('cms.pages'))
        ->assertForbidden();

    $this->post(route('cms.pages.store'), [
        'title' => 'Halaman Gelap',
        'location' => 'Legalitas',
        'status' => 'publish',
    ])->assertForbidden();
});
