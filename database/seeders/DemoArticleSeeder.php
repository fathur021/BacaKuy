<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoArticleSeeder extends Seeder
{
    /**
     * Isi contoh sementara agar seluruh rubrik beranda dapat ditinjau.
     */
    public function run(): void
    {
        $penulis = User::query()->where('role', 'admin')->first() ?? User::query()->first();

        if (! $penulis) {
            return;
        }

        $kategori = Category::query()->orderBy('name')->get();
        $gambar = Post::query()->whereNotNull('image')->inRandomOrder()->value('image');

        $judul = [
            'Contoh Investigasi: Jejak Kebijakan Publik dari Hulu ke Hilir',
            'Contoh Investigasi: Dampak Digitalisasi Layanan Desa',
            'Contoh Investigasi: Akuntabilitas Dana Desa di Kuartal III',
            'Contoh Laporan Khusus: Poros Logistik Nasional yang Baru',
            'Contoh Opini: Menakar Ulang Kemandirian Fiskal Daerah',
            'Contoh Deep Dive: Poros Maritim Pasifik Selatan',
            'Contoh Analisis: Stabilitas Harga Komoditas Strategis',
        ];

        foreach ($judul as $index => $item) {
            Post::firstOrCreate(
                ['slug' => Str::slug($item)],
                [
                    'user_id' => $penulis->id,
                    'category_id' => $kategori->isNotEmpty()
                        ? $kategori[$index % $kategori->count()]->id
                        : null,
                    'title' => $item,
                    'content' => '<p>Contoh laporan untuk mengisi rubrik beranda. '.$item.' menjadi bahan uji tampilan sampai redaksi menerbitkan artikel sungguhan.</p><p>Isi ini sengaja dibuat sebagai data contoh dan dapat dihapus kapan saja dari menu Artikel.</p>',
                    'image' => $gambar,
                    'status' => 'publish',
                    'published_at' => now()->subDays(2 + $index),
                ],
            );
        }
    }
}
