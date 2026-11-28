<?php

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

function buatDataCmsDinamis(): array
{
    $admin = User::factory()->admin()->create();
    $category = Category::create(['name' => 'Ekonomi', 'slug' => 'ekonomi']);
    Category::create(['name' => 'Budaya', 'slug' => 'budaya']);

    $pertama = Post::create([
        'user_id' => $admin->id,
        'category_id' => $category->id,
        'title' => 'Laporan Ekonomi Pertama',
        'slug' => 'laporan-ekonomi-pertama',
        'content' => 'Isi laporan pertama.',
        'status' => 'publish',
        'published_at' => now(),
    ]);

    $kedua = Post::create([
        'user_id' => $admin->id,
        'category_id' => $category->id,
        'title' => 'Laporan Ekonomi Kedua',
        'slug' => 'laporan-ekonomi-kedua',
        'content' => 'Isi laporan kedua.',
        'status' => 'publish',
        'published_at' => now(),
    ]);

    Comment::factory()->create([
        'post_id' => $pertama->id,
        'body' => 'Tanggapan yang disetujui',
    ]);

    Comment::factory()->pending()->create([
        'post_id' => $kedua->id,
        'body' => 'Tanggapan yang menunggu',
    ]);

    return compact('admin', 'category', 'pertama', 'kedua');
}

it('menampilkan tagar dari kategori yang dipakai artikel', function () {
    $data = buatDataCmsDinamis();

    $this->actingAs($data['admin'])
        ->get(route('cms.tags'))
        ->assertSuccessful()
        ->assertSee('#Ekonomi')
        ->assertSee('#Budaya')
        ->assertSee('Trending')
        ->assertSee('Standar')
        ->assertSee(route('categories.create'), false)
        ->assertSee(route('categories.edit', $data['category']), false)
        ->assertDontSee('#APBN2025');
});

it('menampilkan metrik analitik dari data portal', function () {
    $data = buatDataCmsDinamis();

    $this->actingAs($data['admin'])
        ->get(route('cms.analytics'))
        ->assertSuccessful()
        ->assertSee('Artikel Terbit')
        ->assertSee('Komentar Tayang')
        ->assertSee('Distribusi Kanal')
        ->assertSee('Laporan Ekonomi Pertama')
        ->assertDontSee('4,82 jt')
        ->assertDontSee('Google Search & News');
});

it('mengunduh laporan analitik berisi artikel', function () {
    $data = buatDataCmsDinamis();

    $response = $this->actingAs($data['admin'])
        ->get(route('cms.analytics.export'))
        ->assertSuccessful()
        ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

    $isi = $response->streamedContent();

    expect($isi)->toContain('Judul,Kategori,Status,Diterbitkan,"Komentar Disetujui"')
        ->and($isi)->toContain('Laporan Ekonomi Pertama')
        ->and($isi)->toContain('Ekonomi')
        ->and($isi)->not->toContain('Tanggapan yang menunggu');
});
