<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\User;

it('menampilkan input pengaturan yang bisa diubah di CMS', function () {
    $admin = User::factory()->admin()->create();
    SiteSetting::factory()->create([
        'key' => 'site_name',
        'label' => 'Nama Portal',
        'value' => 'BacaKuy',
        'group' => 'identity',
        'sort_order' => 1,
    ]);
    SiteSetting::factory()->create([
        'key' => 'exchange_rate',
        'label' => 'Kurs USD/IDR',
        'value' => '15.620',
        'group' => 'meta',
        'sort_order' => 1,
    ]);
    SiteSetting::factory()->create([
        'key' => 'rss_url',
        'label' => 'Sindikasi & RSS Feed',
        'value' => '/feed',
        'group' => 'footer',
        'sort_order' => 1,
    ]);

    $this->actingAs($admin)
        ->get(route('cms.settings'))
        ->assertSuccessful()
        ->assertSeeInOrder(['Identitas Redaksi', 'Header & Informasi Publik', 'Layanan Footer'])
        ->assertSee('Kurs USD/IDR')
        ->assertSee('name="settings[', false)
        ->assertSee('value="15.620"', false)
        ->assertDontSee('readonly', false);
});

it('memungkinkan admin memperbarui pengaturan portal', function () {
    $admin = User::factory()->admin()->create();
    $setting = SiteSetting::factory()->create([
        'key' => 'exchange_rate',
        'label' => 'Kurs USD/IDR',
        'value' => '15.620',
    ]);

    $this->actingAs($admin)
        ->patch(route('cms.settings.update'), [
            'settings' => [
                $setting->id => [
                    'label' => 'Nilai Tukar',
                    'value' => '16.000',
                ],
            ],
        ])
        ->assertRedirect(route('cms.settings'));

    expect($setting->fresh()->label)->toBe('Nilai Tukar')
        ->and($setting->fresh()->value)->toBe('16.000');
});

it('menolak label pengaturan yang kosong', function () {
    $admin = User::factory()->admin()->create();
    $setting = SiteSetting::factory()->create();

    $this->actingAs($admin)
        ->patch(route('cms.settings.update'), [
            'settings' => [
                $setting->id => [
                    'label' => '',
                    'value' => 'Contoh',
                ],
            ],
        ])
        ->assertSessionHasErrors("settings.{$setting->id}.label");
});

it('menampilkan pengaturan pada halaman publik', function () {
    SiteSetting::factory()->create([
        'key' => 'e_paper_url',
        'label' => 'E-Paper Edisi Baru',
        'value' => '/search',
        'group' => 'meta',
    ]);
    SiteSetting::factory()->create([
        'key' => 'exchange_rate',
        'label' => 'Kurs USD/IDR',
        'value' => '16.000',
        'group' => 'meta',
    ]);

    $this->get('/')
        ->assertSuccessful()
        ->assertSee('E-Paper Edisi Baru')
        ->assertSee(url('/search'), false)
        ->assertSee('16.000');
});

it('menyajikan RSS feed dari artikel yang diterbitkan', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::create(['name' => 'Ekonomi', 'slug' => 'ekonomi']);

    Post::create([
        'user_id' => $admin->id,
        'category_id' => $category->id,
        'title' => 'Artikel Feed Terbit',
        'slug' => 'artikel-feed-terbit',
        'content' => '<p>Isi artikel feed.</p>',
        'status' => 'publish',
        'published_at' => now(),
    ]);

    Post::create([
        'user_id' => $admin->id,
        'category_id' => $category->id,
        'title' => 'Artikel Feed Draf',
        'slug' => 'artikel-feed-draf',
        'content' => '<p>Isi draf feed.</p>',
        'status' => 'draft',
    ]);

    $this->get(route('feed'))
        ->assertSuccessful()
        ->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8')
        ->assertSee('Artikel Feed Terbit')
        ->assertDontSee('Artikel Feed Draf');
});
