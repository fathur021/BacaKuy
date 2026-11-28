<?php

namespace Database\Seeders;

use App\Models\StaticPage;
use Illuminate\Database\Seeder;

class StaticPageSeeder extends Seeder
{
    /**
     * Seed the application's static pages.
     */
    public function run(): void
    {
        $pages = [
            ['title' => 'Tentang Kami & Visi Redaksi', 'slug' => 'tentang-kami', 'location' => 'Institusi Redaksi', 'status' => 'publish'],
            ['title' => 'Pedoman Pemberitaan Media Siber', 'slug' => 'pedoman-media-siber', 'location' => 'Institusi Redaksi', 'status' => 'publish'],
            ['title' => 'Susunan Redaksi & Dewan Kehormatan', 'slug' => 'redaksi', 'location' => 'Institusi Redaksi', 'status' => 'publish'],
            ['title' => 'Kebijakan Privasi & Perlindungan Data', 'slug' => 'kebijakan-privasi', 'location' => 'Legalitas', 'status' => 'publish'],
            ['title' => 'Syarat & Ketentuan Penggunaan', 'slug' => 'syarat-ketentuan', 'location' => 'Legalitas', 'status' => 'publish'],
            ['title' => 'Standar Faktual & Ombudsman', 'slug' => 'standar-faktual-ombudsman', 'location' => 'Institusi Redaksi', 'status' => 'publish'],
            ['title' => 'Karier Jurnalis', 'slug' => 'karier-jurnalis', 'location' => 'Institusi Redaksi', 'status' => 'publish'],
            ['title' => 'Iklan & Kemitraan Media', 'slug' => 'iklan-kemitraan-media', 'location' => 'Layanan Publik', 'status' => 'publish'],
            ['title' => 'Manajemen Preferensi Kuki', 'slug' => 'manajemen-preferensi-kuki', 'location' => 'Legalitas', 'status' => 'publish'],
            ['title' => 'Kontak Kami & Tip Investigasi', 'slug' => 'kontak', 'location' => 'Layanan Publik', 'status' => 'draft'],
        ];

        foreach ($pages as $page) {
            StaticPage::firstOrCreate(
                ['slug' => $page['slug']],
                $page + ['body' => 'Isi halaman '.$page['title'].' akan ditambahkan oleh redaksi.'],
            );
        }
    }
}
