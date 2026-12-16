<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    /**
     * Isi data program studi unggulan.
     */
    public function run(): void
    {
        $programs = [
            [
                'department' => 'sipil',
                'department_name' => 'Jurusan Teknik Sipil & Kebumian',
                'name' => 'Teknik Rekayasa Konstruksi Jalan & Jembatan',
                'slug' => 'teknik-rekayasa-konstruksi-jalan-jembatan',
                'degree' => 'Sarjana Terapan (D4)',
                'accreditation' => 'Akreditasi Baik Sekali',
                'duration' => '8 Semester',
                'description' => 'Membekali mahasiswa dengan keahlian perancangan, manajemen proyek, dan teknologi konstruksi infrastruktur jalan serta jembatan modern.',
                'image' => 'images/prodi_sipil.jpg',
                'image_alt' => 'D4 Teknik Rekayasa Konstruksi Jalan dan Jembatan',
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'department' => 'sipil',
                'department_name' => 'Jurusan Teknik Sipil & Kebumian',
                'name' => 'Teknik Bangunan Rawa',
                'slug' => 'teknik-bangunan-rawa',
                'degree' => 'Sarjana Terapan (D4)',
                'accreditation' => 'Unggulan Daerah',
                'duration' => '8 Semester',
                'description' => 'Program studi khas Kalimantan untuk rekayasa struktur bangunan, geoteknik tanah lunak, dan pengelolaan tata air lahan basah.',
                'image' => 'images/prodi_sipil.jpg',
                'image_alt' => 'D4 Teknik Bangunan Rawa',
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'department' => 'mesin',
                'department_name' => 'Jurusan Teknik Mesin',
                'name' => 'Teknologi Rekayasa Otomotif',
                'slug' => 'teknologi-rekayasa-otomotif',
                'degree' => 'Sarjana Terapan (D4)',
                'accreditation' => 'Akreditasi Baik Sekali',
                'duration' => '8 Semester',
                'description' => 'Mendalami sistem kendali kendaraan modern, diagnostik elektronik otomotif, serta teknologi kendaraan ramah lingkungan.',
                'image' => 'images/prodi_mesin.jpg',
                'image_alt' => 'D4 Teknologi Rekayasa Otomotif',
                'is_published' => true,
                'sort_order' => 3,
            ],
            [
                'department' => 'mesin',
                'department_name' => 'Jurusan Teknik Mesin',
                'name' => 'Teknik Alat Berat',
                'slug' => 'teknik-alat-berat',
                'degree' => 'Diploma III (D3)',
                'accreditation' => 'Mitra Industri',
                'duration' => '6 Semester',
                'description' => 'Menyiapkan tenaga ahli perawatan, overhaul hidrolik, dan diagnostik alat berat sektor pertambangan dan perkebunan.',
                'image' => 'images/prodi_mesin.jpg',
                'image_alt' => 'D3 Alat Berat',
                'is_published' => true,
                'sort_order' => 4,
            ],
            [
                'department' => 'elektro',
                'department_name' => 'Jurusan Teknik Elektro',
                'name' => 'Sistem Informasi Kota Cerdas',
                'slug' => 'sistem-informasi-kota-cerdas',
                'degree' => 'Sarjana Terapan (D4)',
                'accreditation' => 'Transformasi Digital',
                'duration' => '8 Semester',
                'description' => 'Fokus pada rekayasa perangkat lunak, Internet of Things (IoT), dan integrasi data layanan publik untuk kota cerdas.',
                'image' => 'images/prodi_elektro.jpg',
                'image_alt' => 'D4 Sistem Informasi Kota Cerdas',
                'is_published' => true,
                'sort_order' => 5,
            ],
            [
                'department' => 'elektro',
                'department_name' => 'Jurusan Teknik Elektro',
                'name' => 'Teknik Informatika',
                'slug' => 'teknik-informatika',
                'degree' => 'Diploma III (D3)',
                'accreditation' => 'Akreditasi Baik Sekali',
                'duration' => '6 Semester',
                'description' => 'Mengembangkan kompetensi pemrograman web, aplikasi mobile, administrasi jaringan, serta keamanan sistem informasi.',
                'image' => 'images/prodi_elektro.jpg',
                'image_alt' => 'D3 Teknik Informatika',
                'is_published' => true,
                'sort_order' => 6,
            ],
            [
                'department' => 'bisnis',
                'department_name' => 'Jurusan Akuntansi',
                'name' => 'Akuntansi Lembaga Keuangan Syariah',
                'slug' => 'akuntansi-lembaga-keuangan-syariah',
                'degree' => 'Sarjana Terapan (D4)',
                'accreditation' => 'Akreditasi Baik Sekali',
                'duration' => '8 Semester',
                'description' => 'Menyiapkan akuntan terapan yang menguasai pelaporan keuangan syariah, audit, dan manajemen perbankan modern.',
                'image' => 'images/prodi_akuntansi.jpg',
                'image_alt' => 'D4 Akuntansi Lembaga Keuangan Syariah',
                'is_published' => true,
                'sort_order' => 7,
            ],
            [
                'department' => 'bisnis',
                'department_name' => 'Jurusan Administrasi Bisnis',
                'name' => 'Bisnis Digital',
                'slug' => 'bisnis-digital',
                'degree' => 'Sarjana Terapan (D4)',
                'accreditation' => 'Program Unggulan',
                'duration' => '8 Semester',
                'description' => 'Memadukan strategi pemasaran digital, analitika bisnis, e-commerce, dan kewirausahaan berbasis teknologi.',
                'image' => 'images/prodi_akuntansi.jpg',
                'image_alt' => 'D4 Bisnis Digital',
                'is_published' => true,
                'sort_order' => 8,
            ],
            [
                'department' => 'elektro',
                'department_name' => 'Jurusan Teknik Elektro',
                'name' => 'Teknologi Rekayasa Pembangkit Energi',
                'slug' => 'teknologi-rekayasa-pembangkit-energi',
                'degree' => 'Sarjana Terapan (D4)',
                'accreditation' => 'Energi Terbarukan',
                'duration' => '8 Semester',
                'description' => 'Mempelajari operasi, pemeliharaan, serta efisiensi sistem pembangkit listrik konvensional dan energi baru terbarukan.',
                'image' => 'images/prodi_elektro.jpg',
                'image_alt' => 'D4 Teknologi Rekayasa Pembangkit Energi',
                'is_published' => true,
                'sort_order' => 9,
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(
                ['slug' => $program['slug']],
                $program
            );
        }
    }
}
