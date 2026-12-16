<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    /**
     * Isi tautan layanan dan sistem informasi pada footer.
     */
    public function run(): void
    {
        $links = [
            ['label' => 'Sistem Informasi Akademik (SIAKAD)', 'url' => '/program-studi', 'icon' => 'school'],
            ['label' => 'Penerimaan Mahasiswa Baru (PMB)', 'url' => '/program-studi', 'icon' => 'how_to_reg'],
            ['label' => 'UPA Perpustakaan & Repositori', 'url' => '/fasilitas', 'icon' => 'menu_book'],
            ['label' => 'Pusat Penelitian & Pengabdian (P3M)', 'url' => '/profil', 'icon' => 'science'],
            ['label' => 'PPID & Layanan Informasi Publik', 'url' => '/agenda', 'icon' => 'campaign'],
        ];

        foreach ($links as $index => $link) {
            SiteLink::updateOrCreate(
                ['label' => $link['label']],
                [
                    'url' => $link['url'],
                    'group' => 'layanan',
                    'icon' => $link['icon'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
