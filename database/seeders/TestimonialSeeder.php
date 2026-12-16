<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Isi data testimoni beranda.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'quote' => '"Kurikulum praktik 70% di POLIBAN membuat saya langsung siap menangani proyek konstruksi infrastruktur begitu lulus dan bergabung di perusahaan BUMN."',
                'name' => 'Rizky Pratama, S.Tr.T.',
                'role' => 'Alumni D4 Teknik Rekayasa Konstruksi Jalan & Jembatan',
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'quote' => '"Lulusan Jurusan Teknik Mesin dan Alat Berat POLIBAN memiliki etos kerja tinggi, disiplin keselamatan kerja K3, dan kemampuan teknis yang sangat teruji."',
                'name' => 'Hendra Wijaya',
                'role' => 'HR & Training Manager — Mitra Industri Pertambangan',
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'quote' => '"Dukungan dosen dan fasilitas inkubator bisnis digital membantu tim mahasiswa kami menjuarai kompetisi inovasi politeknik tingkat nasional."',
                'name' => 'Nadia Rahmawati',
                'role' => 'Mahasiswi D4 Bisnis Digital',
                'is_published' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['name' => $testimonial['name']],
                $testimonial
            );
        }
    }
}
