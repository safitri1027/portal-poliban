<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    /**
     * Isi data hero slider beranda.
     */
    public function run(): void
    {
        $slides = [
            [
                'badge' => 'Penerimaan Mahasiswa Baru TA 2026/2027',
                'title' => 'Pendidikan Vokasi Unggul dan Berdaya Saing di Sains Terapan',
                'description' => 'Politeknik Negeri Banjarmasin (POLIBAN) mencetak tenaga profesional terampil melalui 5 jurusan dan 19 program studi terapan yang terhubung erat dengan kebutuhan industri nasional.',
                'image' => 'images/hero_kampus_poliban.jpg',
                'image_alt' => 'Gedung Utama Kampus Politeknik Negeri Banjarmasin',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'badge' => 'Kabar Kampus • Desember 2026',
                'title' => 'Innovation & Career Expo POLIBAN 2026 Hadirkan 45 Inovasi Mahasiswa',
                'description' => 'Ajang tahunan karya inovasi teknologi terapan mahasiswa dan bursa kerja mitra industri kembali digelar, membuka peluang karier dan kolaborasi bagi lulusan vokasi Kalimantan Selatan.',
                'image' => 'images/berita_expo.jpg',
                'image_alt' => 'Innovation and Career Expo POLIBAN 2026',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'badge' => 'Fasilitas Vokasi Modern',
                'title' => 'Pembelajaran Praktik Berstandar Industri di Kampus Modern',
                'description' => 'Dukungan laboratorium, bengkel praktik, perpustakaan digital, dan auditorium berkapasitas besar memastikan pengalaman belajar vokasi yang relevan dengan kebutuhan dunia kerja.',
                'image' => 'images/fasilitas_perpustakaan.jpg',
                'image_alt' => 'UPA Perpustakaan dan Ruang Baca Digital POLIBAN',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::updateOrCreate(
                ['title' => $slide['title']],
                $slide
            );
        }
    }
}
