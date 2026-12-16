<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Isi konten halaman statis profil, sambutan pimpinan, serta visi dan misi.
     */
    public function run(): void
    {
        Page::updateOrCreate(
            ['slug' => 'profil'],
            [
                'eyebrow' => 'TENTANG INSTITUSI',
                'title' => 'Profil Politeknik Negeri Banjarmasin',
                'content' => "Politeknik Negeri Banjarmasin (POLIBAN) merupakan perguruan tinggi negeri penyelenggara pendidikan vokasi yang berdiri sejak tahun 1987 di Kota Banjarmasin, Kalimantan Selatan. Berlokasi di kawasan pendidikan Jl. Brigjen H. Hasan Basri, POLIBAN terus berkembang menjadi pusat unggulan sains terapan di Kalimantan.\n\nPenyelenggaraan pendidikan di POLIBAN menekankan penguasaan keahlian terapan (60–70% praktik laboratorium, bengkel, dan studio) yang ditopang sertifikasi kompetensi profesi serta kerja sama magang industri dengan perusahaan nasional maupun multinasional.",
                'meta' => [
                    'banner' => [
                        'eyebrow' => 'TENTANG INSTITUSI',
                        'title' => 'Profil Politeknik Negeri Banjarmasin',
                        'description' => 'Mengenal sejarah, jati diri, visi, misi, dan tujuan strategis POLIBAN sebagai perguruan tinggi vokasi negeri di Kalimantan Selatan.',
                    ],
                    'history' => [
                        'title' => 'Sejarah & Identitas Kampus Vokasi',
                        'paragraphs' => [
                            'Politeknik Negeri Banjarmasin (POLIBAN) merupakan perguruan tinggi negeri penyelenggara pendidikan vokasi yang berdiri sejak tahun 1987 di Kota Banjarmasin, Kalimantan Selatan. Berlokasi di kawasan pendidikan Jl. Brigjen H. Hasan Basri, POLIBAN terus berkembang menjadi pusat unggulan sains terapan di Kalimantan.',
                            'Penyelenggaraan pendidikan di POLIBAN menekankan penguasaan keahlian terapan (60–70% praktik laboratorium, bengkel, dan studio) yang ditopang sertifikasi kompetensi profesi serta kerja sama magang industri dengan perusahaan nasional maupun multinasional.',
                        ],
                        'stats' => [
                            ['value' => '1987', 'label' => 'Tahun Berdiri'],
                            ['value' => 'Baik Sekali', 'label' => 'Akreditasi Institusi'],
                            ['value' => '5 Jurusan', 'label' => 'Rekayasa & Tata Niaga'],
                        ],
                        'image' => 'images/hero_kampus_poliban.jpg',
                        'image_alt' => 'Kawasan Kampus POLIBAN Banjarmasin',
                    ],
                ],
                'image' => 'images/hero_kampus_poliban.jpg',
                'image_alt' => 'Kawasan Kampus POLIBAN Banjarmasin',
                'is_published' => true,
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'sambutan-pimpinan'],
            [
                'eyebrow' => 'SAMBUTAN PIMPINAN KAMPUS',
                'title' => 'Membangun Talenta Vokasi untuk Kemajuan Industri Kalimantan dan Indonesia',
                'content' => "Selamat datang di portal resmi Politeknik Negeri Banjarmasin. Sebagai perguruan tinggi vokasi negeri terkemuka di Kalimantan Selatan, kami berkomitmen menyelenggarakan pendidikan berbasis praktik, riset terapan, dan sertifikasi kompetensi yang relevan dengan transformasi industri modern.\n\nMelalui sinergi erat bersama dunia usaha dan industri, POLIBAN terus menghadirkan fasilitas laboratorium mutakhir serta kurikulum adaptif guna memastikan setiap lulusan siap berkarya dan berinovasi.",
                'meta' => [
                    'leader_name' => 'Pimpinan Direktur POLIBAN',
                    'leader_role' => 'Direktur Politeknik Negeri Banjarmasin',
                ],
                'image' => 'images/direktur_poliban.jpg',
                'image_alt' => 'Joni Riadi, SST., MT — Direktur Politeknik Negeri Banjarmasin',
                'is_published' => true,
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'visi-misi'],
            [
                'eyebrow' => 'VISI & MISI',
                'title' => 'Visi, Misi, dan Tujuan Strategis POLIBAN',
                'content' => 'Visi, misi, dan tujuan strategis Politeknik Negeri Banjarmasin menjadi arah pengembangan institusi dalam menyelenggarakan pendidikan tinggi vokasi yang berkualitas dan berdaya saing.',
                'meta' => [
                    'vision' => [
                        'eyebrow' => 'VISI POLIBAN',
                        'icon' => 'visibility',
                        'text' => '"Menjadi Lembaga Pendidikan Tinggi Vokasi yang Berkualitas dan Unggul dalam Sains Terapan."',
                    ],
                    'missions' => [
                        'Menyelenggarakan pendidikan vokasi yang berkualitas dengan didukung oleh suasana akademik yang kondusif bagi peningkatan mutu sumber daya manusia.',
                        'Melaksanakan penelitian dan pengabdian kepada masyarakat yang memberi kontribusi nyata bagi perkembangan ilmu pengetahuan, teknologi terapan, dan masyarakat.',
                        'Melaksanakan tata kelola dan tata pamong yang menjamin peningkatan kualitas perguruan tinggi secara berkelanjutan.',
                    ],
                    'goals' => [
                        'Meningkatkan mutu penyelenggaraan pendidikan untuk menghasilkan lulusan kompeten dan berdaya saing tinggi.',
                        'Menghasilkan penelitian terapan yang bermanfaat bagi dunia industri dan pembangunan daerah.',
                        'Memperluas kegiatan pengabdian masyarakat melalui penerapan teknologi tepat guna.',
                        'Meningkatkan kinerja institusi melalui manajemen organisasi yang transparan dan akuntabel.',
                    ],
                ],
                'image' => null,
                'image_alt' => null,
                'is_published' => true,
            ]
        );
    }
}
