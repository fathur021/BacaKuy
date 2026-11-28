<?php

use App\Models\StaticPage;

it('menampilkan halaman statis yang diterbitkan', function () {
    $page = StaticPage::factory()->published()->create([
        'title' => 'Tentang BacaKuy',
        'slug' => 'tentang-bacakuy',
        'location' => 'Institusi Redaksi',
        'body' => 'BacaKuy adalah portal berita independen.',
    ]);

    $this->get(route('pages.show', $page))
        ->assertSuccessful()
        ->assertSee('Tentang BacaKuy')
        ->assertSee('BacaKuy adalah portal berita independen.');
});

it('menolak halaman statis yang masih berupa draf', function () {
    $page = StaticPage::factory()->create([
        'title' => 'Draf Kontak',
        'slug' => 'draf-kontak',
    ]);

    $this->get(route('pages.show', $page))->assertNotFound();
});

it('menautkan footer hanya ke halaman statis yang diterbitkan', function () {
    $published = StaticPage::factory()->published()->create([
        'title' => 'Kebijakan Privasi',
        'slug' => 'kebijakan-privasi',
        'location' => 'Legalitas',
    ]);
    $draft = StaticPage::factory()->create([
        'title' => 'Kontak Kami',
        'slug' => 'kontak',
        'location' => 'Layanan Publik',
    ]);

    $this->get('/')
        ->assertSuccessful()
        ->assertSee(route('pages.show', $published), false)
        ->assertDontSee(route('pages.show', $draft), false);
});
