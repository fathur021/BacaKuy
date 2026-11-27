<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\View\View;

class CmsPageController extends Controller
{
    public function tags(): View
    {
        $tags = collect([
            ['name' => '#KebijakanFiskal', 'slug' => 'kebijakan-fiskal', 'status' => 'Terverifikasi', 'articles' => 142, 'views' => '128,4 rb'],
            ['name' => '#APBN2025', 'slug' => 'apbn-2025', 'status' => 'Trending', 'articles' => 312, 'views' => '310,2 rb'],
            ['name' => '#SubsidiBBM', 'slug' => 'subsidi-bbm', 'status' => 'Trending', 'articles' => 98, 'views' => '94,0 rb'],
            ['name' => '#KecerdasanBuatan', 'slug' => 'kecerdasan-buatan', 'status' => 'Topik Khusus', 'articles' => 215, 'views' => '204,6 rb'],
            ['name' => '#HilirisasiNikel', 'slug' => 'hilirisasi-nikel', 'status' => 'Terverifikasi', 'articles' => 189, 'views' => '152,0 rb'],
            ['name' => '#CoreTax', 'slug' => 'core-tax', 'status' => 'Standar', 'articles' => 42, 'views' => '38,9 rb'],
        ]);

        return view('cms.tags', compact('tags'));
    }

    public function media(): View
    {
        $media = Post::whereNotNull('image')
            ->latest()
            ->get(['title', 'image', 'created_at']);

        return view('cms.media', compact('media'));
    }

    public function team(): View
    {
        $users = User::latest()->get();

        return view('cms.team', compact('users'));
    }

    public function analytics(): View
    {
        $metrics = [
            ['label' => 'Total Tayangan Halaman', 'value' => '4,82 jt', 'change' => '+14,2%'],
            ['label' => 'Pengunjung Unik', 'value' => '1,64 jt', 'change' => '+9,8%'],
            ['label' => 'Rata-rata Waktu Baca', 'value' => '4m 32d', 'change' => 'Tinggi'],
            ['label' => 'Konversi Langganan', 'value' => '3,84%', 'change' => '+420 baru'],
        ];

        $sources = [
            ['label' => 'Google Search & News', 'value' => 52],
            ['label' => 'Akses Langsung', 'value' => 24],
            ['label' => 'Media Sosial', 'value' => 16],
            ['label' => 'Buletin Surel', 'value' => 8],
        ];

        $topPosts = Post::where('status', 'publish')
            ->with('category')
            ->latest('published_at')
            ->take(5)
            ->get(['id', 'title', 'category_id', 'published_at']);

        return view('cms.analytics', compact('metrics', 'sources', 'topPosts'));
    }

    public function comments(): View
    {
        $comments = collect([
            ['name' => 'Aris Prasetyo', 'type' => 'Pembaca Pro', 'status' => 'Menunggu', 'article' => 'Evaluasi Dampak Regulasi Pajak Baru', 'body' => 'Analisis yang berimbang, namun insentif UMKM di kuartal ketiga perlu dibahas lebih lanjut.'],
            ['name' => 'Budi_Anon99', 'type' => 'Akun Baru', 'status' => 'Ditandai', 'article' => 'Strategi Moneter BI dan Kebijakan Fiskal 2025', 'body' => 'Komentar ini menunggu tinjauan karena mengandung tautan mencurigakan.'],
            ['name' => 'Nadia Siregar', 'type' => 'Pembaca Terverifikasi', 'status' => 'Menunggu', 'article' => 'Kemenkes Luncurkan Rekam Medis Terpadu', 'body' => 'Bagaimana perlindungan data pasien di lapangan?'],
        ]);

        return view('cms.comments', compact('comments'));
    }

    public function settings(): View
    {
        $settings = [
            ['label' => 'Nama Portal', 'value' => 'BacaKuy'],
            ['label' => 'Slogan Editorial', 'value' => 'Harian Jurnalisme Independen'],
            ['label' => 'Domain Utama', 'value' => 'bacakuy.id'],
            ['label' => 'Email Redaksi', 'value' => 'redaksi@bacakuy.id'],
        ];

        return view('cms.settings', compact('settings'));
    }

    public function pages(): View
    {
        $pages = collect([
            ['title' => 'Tentang Kami & Visi Redaksi', 'slug' => '/tentang-kami', 'location' => 'Institusi Redaksi', 'status' => 'Terbit'],
            ['title' => 'Pedoman Pemberitaan Media Siber', 'slug' => '/pedoman-media-siber', 'location' => 'Institusi Redaksi', 'status' => 'Terbit'],
            ['title' => 'Susunan Redaksi & Dewan Kehormatan', 'slug' => '/redaksi', 'location' => 'Institusi Redaksi', 'status' => 'Terbit'],
            ['title' => 'Kebijakan Privasi & Perlindungan Data', 'slug' => '/kebijakan-privasi', 'location' => 'Legalitas', 'status' => 'Terbit'],
            ['title' => 'Syarat & Ketentuan Penggunaan', 'slug' => '/syarat-ketentuan', 'location' => 'Legalitas', 'status' => 'Terbit'],
            ['title' => 'Kontak Kami & Tip Investigasi', 'slug' => '/kontak', 'location' => 'Layanan Publik', 'status' => 'Draf'],
        ]);

        return view('cms.pages', compact('pages'));
    }
}
