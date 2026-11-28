<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Seed the portal settings.
     */
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'label' => 'Nama Portal', 'value' => 'BacaKuy', 'group' => 'identity', 'sort_order' => 1],
            ['key' => 'tagline', 'label' => 'Slogan Editorial', 'value' => 'Harian Jurnalisme Independen', 'group' => 'identity', 'sort_order' => 2],
            ['key' => 'domain', 'label' => 'Domain Utama', 'value' => 'bacakuy.id', 'group' => 'identity', 'sort_order' => 3],
            ['key' => 'editorial_email', 'label' => 'Email Redaksi', 'value' => 'redaksi@bacakuy.id', 'group' => 'identity', 'sort_order' => 4],
            ['key' => 'e_paper_url', 'label' => 'E-Paper', 'value' => '/#artikel', 'group' => 'meta', 'sort_order' => 1],
            ['key' => 'archive_url', 'label' => 'Arsip Digital', 'value' => '/search', 'group' => 'meta', 'sort_order' => 2],
            ['key' => 'newsletter_url', 'label' => 'Newsletter', 'value' => '/register', 'group' => 'meta', 'sort_order' => 3],
            ['key' => 'exchange_rate', 'label' => 'Kurs USD/IDR', 'value' => '15.620', 'group' => 'meta', 'sort_order' => 4],
            ['key' => 'rss_url', 'label' => 'Sindikasi & RSS Feed', 'value' => '/feed', 'group' => 'footer', 'sort_order' => 1],
        ];

        foreach ($settings as $setting) {
            SiteSetting::firstOrCreate(
                ['key' => $setting['key']],
                $setting,
            );
        }
    }
}
