<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Isi data agenda kegiatan kampus.
     */
    public function run(): void
    {
        $events = [
            [
                'title' => 'Seminar Nasional Sains Terapan & Infrastruktur Lahan Basah 2026',
                'slug' => 'seminar-nasional-sains-terapan-infrastruktur-lahan-basah-2026',
                'category' => Event::CATEGORY_SEMINAR,
                'description' => 'Seminar nasional yang membahas perkembangan sains terapan dan infrastruktur lahan basah bersama akademisi serta praktisi konstruksi nasional.',
                'location' => 'Auditorium POLIBAN',
                'event_date' => '2026-12-18',
                'start_time' => '09:00:00',
                'end_time' => '12:30:00',
                'cta_label' => 'Daftar Seminar',
                'cta_url' => null,
                'is_published' => true,
            ],
            [
                'title' => 'Workshop AI & 5D BIM Master Challenge untuk Mahasiswa Teknik Sipil',
                'slug' => 'workshop-ai-5d-bim-master-challenge-teknik-sipil',
                'category' => Event::CATEGORY_WORKSHOP,
                'description' => 'Pelatihan penerapan kecerdasan artifisial dan pemodelan 5D BIM untuk mahasiswa Teknik Sipil semester 3–7.',
                'location' => 'Lab Komputer Gedung Teknik Sipil',
                'event_date' => '2026-12-22',
                'start_time' => '08:30:00',
                'end_time' => '16:00:00',
                'cta_label' => 'Lihat Panduan',
                'cta_url' => null,
                'is_published' => true,
            ],
            [
                'title' => 'Seleksi Internal Kompetisi Jembatan Indonesia & Kontes Robotika POLIBAN',
                'slug' => 'seleksi-internal-kompetisi-jembatan-indonesia-kontes-robotika-poliban',
                'category' => Event::CATEGORY_LOMBA,
                'description' => 'Seleksi internal untuk memilih tim perwakilan POLIBAN pada Kompetisi Jembatan Indonesia dan Kontes Robotika. Pendaftaran tim ditutup 5 Januari 2027.',
                'location' => 'Student Center & Workshop Terpadu',
                'event_date' => '2027-01-12',
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'cta_label' => 'Daftarkan Tim',
                'cta_url' => null,
                'is_published' => true,
            ],
            [
                'title' => 'Talk Show Kewirausahaan Muda & Sosialisasi Program Mahasiswa Wirausaha (PMW)',
                'slug' => 'talk-show-kewirausahaan-muda-sosialisasi-pmw',
                'category' => Event::CATEGORY_MAHASISWA,
                'description' => 'Diskusi kewirausahaan muda dan sosialisasi Program Mahasiswa Wirausaha yang diselenggarakan BEM bersama Inkubator Bisnis.',
                'location' => 'Ruang Serbaguna Gedung Administrasi Bisnis',
                'event_date' => '2027-01-20',
                'start_time' => '13:30:00',
                'end_time' => '16:30:00',
                'cta_label' => 'Info Kegiatan',
                'cta_url' => null,
                'is_published' => true,
            ],
            [
                'title' => 'Uji Sertifikasi Kompetensi BNSP Skema Teknisi Akuntansi & Jaringan Komputer',
                'slug' => 'uji-sertifikasi-kompetensi-bnsp-teknisi-akuntansi-jaringan-komputer',
                'category' => Event::CATEGORY_WORKSHOP,
                'description' => 'Uji sertifikasi kompetensi BNSP untuk mahasiswa tingkat akhir pada skema Teknisi Akuntansi dan Jaringan Komputer di LSP P1 POLIBAN.',
                'location' => 'LSP P1 Politeknik Negeri Banjarmasin',
                'event_date' => '2027-02-04',
                'start_time' => '09:00:00',
                'end_time' => '15:00:00',
                'cta_label' => 'Cek Persyaratan',
                'cta_url' => null,
                'is_published' => true,
            ],
        ];

        foreach ($events as $event) {
            Event::updateOrCreate(
                ['slug' => $event['slug']],
                $event
            );
        }
    }
}
