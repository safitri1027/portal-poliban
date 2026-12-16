<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Isi data fasilitas kampus.
     */
    public function run(): void
    {
        $facilities = [
            [
                'title' => 'UPA Perpustakaan & E-Library',
                'slug' => 'upa-perpustakaan-e-library',
                'category' => 'LITERASI & RISET',
                'icon' => 'menu_book',
                'description' => 'Menyediakan lebih dari 28.000 koleksi buku cetak, akses E-Jurnal Cambridge, ruang diskusi kedap suara, dan layanan repositori tugas akhir.',
                'image' => 'images/fasilitas_perpustakaan.jpg',
                'image_alt' => 'UPA Perpustakaan dan Ruang Baca Digital',
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Bengkel Manufaktur & Alat Berat',
                'slug' => 'bengkel-manufaktur-alat-berat',
                'category' => 'WORKSHOP INDUSTRI',
                'icon' => 'precision_manufacturing',
                'description' => 'Dilengkapi mesin bubut CNC, simulator hidrolik alat berat, ruang las berstandar K3, serta unit kendaraan praktik otomotif modern.',
                'image' => 'images/prodi_mesin.jpg',
                'image_alt' => 'Bengkel Manufaktur dan Alat Berat',
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Lab Otomasi, Energi & Informatika',
                'slug' => 'lab-otomasi-energi-informatika',
                'category' => 'TEKNOLOGI & IOT',
                'icon' => 'memory',
                'description' => 'Laboratorium PLC industri, simulasi pembangkit energi terbarukan, jaringan komputer Cisco Academy, dan studio pengembangan perangkat lunak.',
                'image' => 'images/prodi_elektro.jpg',
                'image_alt' => 'Laboratorium Elektronika, Otomasi, dan Informatika',
                'is_published' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Lab Uji Material & Survei Geomatika',
                'slug' => 'lab-uji-material-survei-geomatika',
                'category' => 'REKAYASA SIPIL',
                'icon' => 'architecture',
                'description' => 'Fasilitas pengujian beton, mekanika tanah rawa, hidraulika, serta perangkat pemetaan drone fotogrametri dan Total Station.',
                'image' => 'images/prodi_sipil.jpg',
                'image_alt' => 'Laboratorium Uji Bahan dan Geomatika',
                'is_published' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Auditorium & Gedung Serbaguna',
                'slug' => 'auditorium-gedung-serbaguna',
                'category' => 'KONVENSI & ACARA',
                'icon' => 'stadium',
                'description' => 'Ruang utama berkapasitas 1.200 kursi dengan tata suara akustik modern untuk wisuda, seminar nasional, dan bursa kerja industri.',
                'image' => 'images/fasilitas_auditorium.jpg',
                'image_alt' => 'Auditorium dan Gedung Serbaguna POLIBAN',
                'is_published' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Galeri Investasi & Mini Bank Syariah',
                'slug' => 'galeri-investasi-mini-bank-syariah',
                'category' => 'TATA NIAGA',
                'icon' => 'monitoring',
                'description' => 'Simulasi perbankan syariah, galeri investasi pasar modal BEI, serta studio pemasaran digital untuk mahasiswa Akuntansi dan Administrasi Bisnis.',
                'image' => 'images/prodi_akuntansi.jpg',
                'image_alt' => 'Galeri Investasi dan Lab Bisnis Digital',
                'is_published' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(
                ['slug' => $facility['slug']],
                $facility
            );
        }
    }
}
