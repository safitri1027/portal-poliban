<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'slides' => $this->heroSlides(),
            'stats' => $this->heroStats(),
            'welcome' => $this->welcome(),
            'departments' => $this->departments(),
            'latestNews' => array_slice($this->news(), 0, 2),
            'announcements' => $this->announcements(),
            'homeFacilities' => $this->homeFacilities(),
            'testimonials' => $this->testimonials(),
        ]);
    }

    public function profile(): View
    {
        return view('pages.profile', [
            'profile' => $this->profileContent(),
        ]);
    }

    public function studyPrograms(): View
    {
        $programs = $this->studyProgramsData();

        $counts = ['all' => count($programs)];
        foreach ($programs as $program) {
            $counts[$program['dept']] = ($counts[$program['dept']] ?? 0) + 1;
        }

        return view('pages.study-programs', [
            'programs' => $programs,
            'departments' => $this->departmentTabs(),
            'counts' => $counts,
        ]);
    }

    public function facilities(): View
    {
        return view('pages.facilities', [
            'facilities' => $this->facilitiesData(),
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $query = mb_substr($query, 0, 100);

        $allNews = $this->news();
        $perPage = 6;
        $page = LengthAwarePaginator::resolveCurrentPage('page');
        $page = max(1, (int) $page);

        $featured = null;

        if ($query !== '') {
            $needle = mb_strtolower($query);
            $filtered = array_values(array_filter($allNews, function (array $item) use ($needle): bool {
                $haystack = mb_strtolower(implode(' ', [
                    $item['title'],
                    $item['excerpt'],
                    $item['category'],
                    $item['rubric'],
                    $item['author'],
                    implode(' ', $item['content']),
                ]));

                return str_contains($haystack, $needle);
            }));

            $total = count($filtered);
            $items = array_slice($filtered, ($page - 1) * $perPage, $perPage);
        } else {
            $remaining = $allNews;
            if ($page === 1) {
                $featured = array_shift($remaining);
            }

            $total = count($remaining);
            $items = array_slice($remaining, ($page - 1) * $perPage, $perPage);
        }

        $news = new LengthAwarePaginator($items, $total, $perPage, $page, [
            'path' => route('news.index'),
            'pageName' => 'page',
            'query' => $query !== '' ? ['q' => $query] : [],
        ]);

        return view('pages.news.index', [
            'featured' => $featured,
            'news' => $news,
            'query' => $query,
            'totalAll' => count($allNews),
        ]);
    }

    public function newsShow(string $slug): View
    {
        $allNews = $this->news();
        $index = array_search($slug, array_column($allNews, 'slug'), true);

        abort_if($index === false, 404);

        $news = $allNews[$index];
        $related = array_values(array_filter(
            $allNews,
            fn (array $item): bool => $item['slug'] !== $slug
        ));

        return view('pages.news.show', [
            'news' => $news,
            'related' => array_slice($related, 0, 3),
        ]);
    }

    public function agenda(): View
    {
        $agenda = $this->agendaItems();

        $counts = ['all' => count($agenda)];
        foreach ($agenda as $item) {
            $counts[$item['category']] = ($counts[$item['category']] ?? 0) + 1;
        }

        return view('pages.agenda', [
            'agenda' => $agenda,
            'agendaTabs' => [
                ['key' => 'all', 'label' => 'Semua Agenda'],
                ['key' => 'seminar', 'label' => 'Seminar'],
                ['key' => 'workshop', 'label' => 'Workshop'],
                ['key' => 'lomba', 'label' => 'Lomba'],
                ['key' => 'mahasiswa', 'label' => 'Kegiatan Mahasiswa'],
            ],
            'counts' => $counts,
        ]);
    }

    private function heroSlides(): array
    {
        return [
            [
                'badge' => 'Penerimaan Mahasiswa Baru TA 2026/2027',
                'badge_icon' => 'verified',
                'title' => 'Pendidikan Vokasi Unggul dan Berdaya Saing di Sains Terapan',
                'description' => 'Politeknik Negeri Banjarmasin (POLIBAN) mencetak tenaga profesional terampil melalui 5 jurusan dan 19 program studi terapan yang terhubung erat dengan kebutuhan industri nasional.',
                'image' => 'images/hero_kampus_poliban.jpg',
                'alt' => 'Gedung Utama Kampus Politeknik Negeri Banjarmasin',
            ],
            [
                'badge' => 'Kabar Kampus • Desember 2026',
                'badge_icon' => 'verified',
                'title' => 'Innovation & Career Expo POLIBAN 2026 Hadirkan 45 Inovasi Mahasiswa',
                'description' => 'Ajang tahunan karya inovasi teknologi terapan mahasiswa dan bursa kerja mitra industri kembali digelar, membuka peluang karier dan kolaborasi bagi lulusan vokasi Kalimantan Selatan.',
                'image' => 'images/berita_expo.jpg',
                'alt' => 'Innovation and Career Expo POLIBAN 2026',
            ],
            [
                'badge' => 'Fasilitas Vokasi Modern',
                'badge_icon' => 'verified',
                'title' => 'Pembelajaran Praktik Berstandar Industri di Kampus Modern',
                'description' => 'Dukungan laboratorium, bengkel praktik, perpustakaan digital, dan auditorium berkapasitas besar memastikan pengalaman belajar vokasi yang relevan dengan kebutuhan dunia kerja.',
                'image' => 'images/fasilitas_perpustakaan.jpg',
                'alt' => 'UPA Perpustakaan dan Ruang Baca Digital POLIBAN',
            ],
        ];
    }

    private function heroStats(): array
    {
        return [
            ['value' => '5', 'label' => 'Jurusan Utama'],
            ['value' => '19', 'label' => 'Program Studi'],
            ['value' => '5.400+', 'label' => 'Mahasiswa Aktif'],
            ['value' => '120+', 'label' => 'Mitra Industri'],
        ];
    }

    private function welcome(): array
    {
        return [
            'eyebrow' => 'SAMBUTAN PIMPINAN KAMPUS',
            'title' => 'Membangun Talenta Vokasi untuk Kemajuan Industri Kalimantan dan Indonesia',
            'paragraphs' => [
                'Selamat datang di portal resmi Politeknik Negeri Banjarmasin. Sebagai perguruan tinggi vokasi negeri terkemuka di Kalimantan Selatan, kami berkomitmen menyelenggarakan pendidikan berbasis praktik, riset terapan, dan sertifikasi kompetensi yang relevan dengan transformasi industri modern.',
                'Melalui sinergi erat bersama dunia usaha dan industri, POLIBAN terus menghadirkan fasilitas laboratorium mutakhir serta kurikulum adaptif guna memastikan setiap lulusan siap berkarya dan berinovasi.',
            ],
            'name' => 'Pimpinan Direktur POLIBAN',
            'role' => 'Direktur Politeknik Negeri Banjarmasin',
            'image' => 'images/direktur_poliban.jpg',
            'alt' => 'Joni Riadi, SST., MT — Direktur Politeknik Negeri Banjarmasin',
        ];
    }

    private function departments(): array
    {
        return [
            [
                'dept' => 'sipil',
                'count' => '5 Program Studi',
                'title' => 'Teknik Sipil & Kebumian',
                'description' => 'Konstruksi jalan & jembatan, bangunan rawa, teknologi geomatika, teknik sipil, dan pertambangan.',
                'levels' => 'D3 & D4',
                'image' => 'images/prodi_sipil.jpg',
                'alt' => 'Jurusan Teknik Sipil dan Kebumian',
            ],
            [
                'dept' => 'mesin',
                'count' => '4 Program Studi',
                'title' => 'Teknik Mesin & Alat Berat',
                'description' => 'Teknologi rekayasa otomotif, teknik mesin manufaktur, alat berat, dan pemeliharaan prediktif.',
                'levels' => 'D2, D3 & D4',
                'image' => 'images/prodi_mesin.jpg',
                'alt' => 'Jurusan Teknik Mesin',
            ],
            [
                'dept' => 'elektro',
                'count' => '6 Program Studi',
                'title' => 'Teknik Elektro & Informatika',
                'description' => 'Pembangkit energi, sistem informasi kota cerdas, otomasi industri, teknik listrik, dan informatika.',
                'levels' => 'D3 & D4',
                'image' => 'images/prodi_elektro.jpg',
                'alt' => 'Jurusan Teknik Elektro',
            ],
            [
                'dept' => 'bisnis',
                'count' => '6 Program Studi',
                'title' => 'Akuntansi & Bisnis Digital',
                'description' => 'Akuntansi lembaga keuangan syariah, sistem informasi akuntansi, bisnis digital, dan administrasi bisnis.',
                'levels' => 'D3 & D4',
                'image' => 'images/prodi_akuntansi.jpg',
                'alt' => 'Jurusan Akuntansi dan Administrasi Bisnis',
            ],
        ];
    }

    private function announcements(): array
    {
        return [
            [
                'category' => 'Akademik',
                'badge_variant' => 'accent',
                'date' => '04 Des 2026',
                'title' => 'Penetapan Prodi D4 Teknik Bangunan Rawa Serumpun Teknik Sipil',
            ],
            [
                'category' => 'PMB',
                'badge_variant' => 'neutral',
                'date' => '25 Nov 2026',
                'title' => 'Jadwal Sosialisasi Jalur SNBP, SNBT, dan Mandiri POLIBAN 2027',
            ],
            [
                'category' => 'Kepegawaian',
                'badge_variant' => 'neutral',
                'date' => '17 Nov 2026',
                'title' => 'Pengumuman Seleksi Penerimaan CPNS Kemdiktisaintek Lingkungan POLIBAN',
            ],
            [
                'category' => 'RPL',
                'badge_variant' => 'accent',
                'date' => '10 Nov 2026',
                'title' => 'Pendaftaran Program Rekognisi Pembelajaran Lampau (RPL) Mitra Industri',
            ],
        ];
    }

    private function homeFacilities(): array
    {
        return [
            [
                'title' => 'UPA Perpustakaan & E-Jurnal',
                'description' => 'Akses ribuan koleksi referensi teknik, bisnis, serta langganan jurnal internasional Cambridge dan repositori tugas akhir digital.',
                'image' => 'images/fasilitas_perpustakaan.jpg',
                'alt' => 'UPA Perpustakaan POLIBAN',
            ],
            [
                'title' => 'Bengkel & Laboratorium Terpadu',
                'description' => 'Fasilitas praktik berstandar industri untuk pengujian material sipil, mesin CNC, sistem tenaga listrik, dan laboratorium komputer.',
                'image' => 'images/prodi_mesin.jpg',
                'alt' => 'Bengkel dan Laboratorium Terpadu',
            ],
            [
                'title' => 'Auditorium & Pusat Kemahasiswaan',
                'description' => 'Ruang konvensi berkapasitas besar untuk wisuda, seminar nasional, pameran inovasi, dan pengembangan bakat mahasiswa.',
                'image' => 'images/fasilitas_auditorium.jpg',
                'alt' => 'Auditorium dan Gedung Serbaguna',
            ],
        ];
    }

    private function testimonials(): array
    {
        return [
            [
                'quote' => '"Kurikulum praktik 70% di POLIBAN membuat saya langsung siap menangani proyek konstruksi infrastruktur begitu lulus dan bergabung di perusahaan BUMN."',
                'name' => 'Rizky Pratama, S.Tr.T.',
                'role' => 'Alumni D4 Teknik Rekayasa Konstruksi Jalan & Jembatan',
            ],
            [
                'quote' => '"Lulusan Jurusan Teknik Mesin dan Alat Berat POLIBAN memiliki etos kerja tinggi, disiplin keselamatan kerja K3, dan kemampuan teknis yang sangat teruji."',
                'name' => 'Hendra Wijaya',
                'role' => 'HR & Training Manager — Mitra Industri Pertambangan',
            ],
            [
                'quote' => '"Dukungan dosen dan fasilitas inkubator bisnis digital membantu tim mahasiswa kami menjuarai kompetisi inovasi politeknik tingkat nasional."',
                'name' => 'Nadia Rahmawati',
                'role' => 'Mahasiswi D4 Bisnis Digital',
            ],
        ];
    }

    private function profileContent(): array
    {
        return [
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
                'alt' => 'Kawasan Kampus POLIBAN Banjarmasin',
            ],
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
        ];
    }

    private function departmentTabs(): array
    {
        return [
            ['key' => 'all', 'label' => 'Semua Jurusan'],
            ['key' => 'sipil', 'label' => 'Teknik Sipil & Kebumian'],
            ['key' => 'mesin', 'label' => 'Teknik Mesin'],
            ['key' => 'elektro', 'label' => 'Teknik Elektro'],
            ['key' => 'bisnis', 'label' => 'Akuntansi & Administrasi Bisnis'],
        ];
    }

    private function studyProgramsData(): array
    {
        return [
            [
                'dept' => 'sipil',
                'degree' => 'Sarjana Terapan (D4)',
                'degree_variant' => 'accent',
                'note' => 'Akreditasi Baik Sekali',
                'title' => 'Teknik Rekayasa Konstruksi Jalan & Jembatan',
                'description' => 'Membekali mahasiswa dengan keahlian perancangan, manajemen proyek, dan teknologi konstruksi infrastruktur jalan serta jembatan modern.',
                'department_name' => 'Jurusan Teknik Sipil & Kebumian',
                'duration' => '8 Semester',
                'image' => 'images/prodi_sipil.jpg',
                'alt' => 'D4 Teknik Rekayasa Konstruksi Jalan dan Jembatan',
            ],
            [
                'dept' => 'sipil',
                'degree' => 'Sarjana Terapan (D4)',
                'degree_variant' => 'accent',
                'note' => 'Unggulan Daerah',
                'title' => 'Teknik Bangunan Rawa',
                'description' => 'Program studi khas Kalimantan untuk rekayasa struktur bangunan, geoteknik tanah lunak, dan pengelolaan tata air lahan basah.',
                'department_name' => 'Jurusan Teknik Sipil & Kebumian',
                'duration' => '8 Semester',
                'image' => 'images/prodi_sipil.jpg',
                'alt' => 'D4 Teknik Bangunan Rawa',
            ],
            [
                'dept' => 'mesin',
                'degree' => 'Sarjana Terapan (D4)',
                'degree_variant' => 'accent',
                'note' => 'Akreditasi Baik Sekali',
                'title' => 'Teknologi Rekayasa Otomotif',
                'description' => 'Mendalami sistem kendali kendaraan modern, diagnostik elektronik otomotif, serta teknologi kendaraan ramah lingkungan.',
                'department_name' => 'Jurusan Teknik Mesin',
                'duration' => '8 Semester',
                'image' => 'images/prodi_mesin.jpg',
                'alt' => 'D4 Teknologi Rekayasa Otomotif',
            ],
            [
                'dept' => 'mesin',
                'degree' => 'Diploma III (D3)',
                'degree_variant' => 'neutral',
                'note' => 'Mitra Industri',
                'title' => 'Teknik Alat Berat',
                'description' => 'Menyiapkan tenaga ahli perawatan, overhaul hidrolik, dan diagnostik alat berat sektor pertambangan dan perkebunan.',
                'department_name' => 'Jurusan Teknik Mesin',
                'duration' => '6 Semester',
                'image' => 'images/prodi_mesin.jpg',
                'alt' => 'D3 Alat Berat',
            ],
            [
                'dept' => 'elektro',
                'degree' => 'Sarjana Terapan (D4)',
                'degree_variant' => 'accent',
                'note' => 'Transformasi Digital',
                'title' => 'Sistem Informasi Kota Cerdas',
                'description' => 'Fokus pada rekayasa perangkat lunak, Internet of Things (IoT), dan integrasi data layanan publik untuk kota cerdas.',
                'department_name' => 'Jurusan Teknik Elektro',
                'duration' => '8 Semester',
                'image' => 'images/prodi_elektro.jpg',
                'alt' => 'D4 Sistem Informasi Kota Cerdas',
            ],
            [
                'dept' => 'elektro',
                'degree' => 'Diploma III (D3)',
                'degree_variant' => 'neutral',
                'note' => 'Akreditasi Baik Sekali',
                'title' => 'Teknik Informatika',
                'description' => 'Mengembangkan kompetensi pemrograman web, aplikasi mobile, administrasi jaringan, serta keamanan sistem informasi.',
                'department_name' => 'Jurusan Teknik Elektro',
                'duration' => '6 Semester',
                'image' => 'images/prodi_elektro.jpg',
                'alt' => 'D3 Teknik Informatika',
            ],
            [
                'dept' => 'bisnis',
                'degree' => 'Sarjana Terapan (D4)',
                'degree_variant' => 'accent',
                'note' => 'Akreditasi Baik Sekali',
                'title' => 'Akuntansi Lembaga Keuangan Syariah',
                'description' => 'Menyiapkan akuntan terapan yang menguasai pelaporan keuangan syariah, audit, dan manajemen perbankan modern.',
                'department_name' => 'Jurusan Akuntansi',
                'duration' => '8 Semester',
                'image' => 'images/prodi_akuntansi.jpg',
                'alt' => 'D4 Akuntansi Lembaga Keuangan Syariah',
            ],
            [
                'dept' => 'bisnis',
                'degree' => 'Sarjana Terapan (D4)',
                'degree_variant' => 'accent',
                'note' => 'Program Unggulan',
                'title' => 'Bisnis Digital',
                'description' => 'Memadukan strategi pemasaran digital, analitika bisnis, e-commerce, dan kewirausahaan berbasis teknologi.',
                'department_name' => 'Jurusan Administrasi Bisnis',
                'duration' => '8 Semester',
                'image' => 'images/prodi_akuntansi.jpg',
                'alt' => 'D4 Bisnis Digital',
            ],
            [
                'dept' => 'elektro',
                'degree' => 'Sarjana Terapan (D4)',
                'degree_variant' => 'accent',
                'note' => 'Energi Terbarukan',
                'title' => 'Teknologi Rekayasa Pembangkit Energi',
                'description' => 'Mempelajari operasi, pemeliharaan, serta efisiensi sistem pembangkit listrik konvensional dan energi baru terbarukan.',
                'department_name' => 'Jurusan Teknik Elektro',
                'duration' => '8 Semester',
                'image' => 'images/prodi_elektro.jpg',
                'alt' => 'D4 Teknologi Rekayasa Pembangkit Energi',
            ],
        ];
    }

    private function facilitiesData(): array
    {
        return [
            [
                'eyebrow' => 'LITERASI & RISET',
                'icon' => 'menu_book',
                'title' => 'UPA Perpustakaan & E-Library',
                'description' => 'Menyediakan lebih dari 28.000 koleksi buku cetak, akses E-Jurnal Cambridge, ruang diskusi kedap suara, dan layanan repositori tugas akhir.',
                'image' => 'images/fasilitas_perpustakaan.jpg',
                'alt' => 'UPA Perpustakaan dan Ruang Baca Digital',
            ],
            [
                'eyebrow' => 'WORKSHOP INDUSTRI',
                'icon' => 'precision_manufacturing',
                'title' => 'Bengkel Manufaktur & Alat Berat',
                'description' => 'Dilengkapi mesin bubut CNC, simulator hidrolik alat berat, ruang las berstandar K3, serta unit kendaraan praktik otomotif modern.',
                'image' => 'images/prodi_mesin.jpg',
                'alt' => 'Bengkel Manufaktur dan Alat Berat',
            ],
            [
                'eyebrow' => 'TEKNOLOGI & IOT',
                'icon' => 'memory',
                'title' => 'Lab Otomasi, Energi & Informatika',
                'description' => 'Laboratorium PLC industri, simulasi pembangkit energi terbarukan, jaringan komputer Cisco Academy, dan studio pengembangan perangkat lunak.',
                'image' => 'images/prodi_elektro.jpg',
                'alt' => 'Laboratorium Elektronika, Otomasi, dan Informatika',
            ],
            [
                'eyebrow' => 'REKAYASA SIPIL',
                'icon' => 'architecture',
                'title' => 'Lab Uji Material & Survei Geomatika',
                'description' => 'Fasilitas pengujian beton, mekanika tanah rawa, hidraulika, serta perangkat pemetaan drone fotogrametri dan Total Station.',
                'image' => 'images/prodi_sipil.jpg',
                'alt' => 'Laboratorium Uji Bahan dan Geomatika',
            ],
            [
                'eyebrow' => 'KONVENSI & ACARA',
                'icon' => 'stadium',
                'title' => 'Auditorium & Gedung Serbaguna',
                'description' => 'Ruang utama berkapasitas 1.200 kursi dengan tata suara akustik modern untuk wisuda, seminar nasional, dan bursa kerja industri.',
                'image' => 'images/fasilitas_auditorium.jpg',
                'alt' => 'Auditorium dan Gedung Serbaguna POLIBAN',
            ],
            [
                'eyebrow' => 'TATA NIAGA',
                'icon' => 'monitoring',
                'title' => 'Galeri Investasi & Mini Bank Syariah',
                'description' => 'Simulasi perbankan syariah, galeri investasi pasar modal BEI, serta studio pemasaran digital untuk mahasiswa Akuntansi dan Administrasi Bisnis.',
                'image' => 'images/prodi_akuntansi.jpg',
                'alt' => 'Galeri Investasi dan Lab Bisnis Digital',
            ],
        ];
    }

    private function news(): array
    {
        $raw = [
            [
                'slug' => 'gubernur-kalsel-kunjungi-innovation-career-expo-poliban-2026',
                'title' => 'Gubernur Kalimantan Selatan Kunjungi Innovation & Career Expo POLIBAN 2026',
                'card_title' => 'Gubernur Kalsel Kunjungi Innovation & Career Expo POLIBAN 2026',
                'excerpt' => 'Ajang tahunan Innovation & Career Expo POLIBAN 2026 resmi dibuka bersama jajaran Forkopimda Kalimantan Selatan, menampilkan 45 karya inovasi teknologi terapan mahasiswa dan 30 stan rekrutmen mitra industri.',
                'card_excerpt' => 'Pameran inovasi karya mahasiswa vokasi dan bursa kerja mitra industri menarik ribuan pengunjung di Aula Kampus POLIBAN.',
                'category' => 'Kemahasiswaan',
                'rubric' => 'Humas POLIBAN',
                'author' => 'Humas POLIBAN',
                'date' => '2026-12-09',
                'image' => 'images/berita_expo.jpg',
                'alt' => 'Innovation and Career Expo POLIBAN 2026',
                'content' => [
                    'Gubernur Kalimantan Selatan bersama jajaran Forum Koordinasi Pimpinan Daerah (Forkopimda) resmi membuka Innovation & Career Expo POLIBAN 2026 di Aula Kampus Politeknik Negeri Banjarmasin. Kegiatan tahunan ini menjadi panggung bagi mahasiswa vokasi untuk memamerkan karya inovasi teknologi terapan kepada dunia industri dan masyarakat luas.',
                    'Sebanyak 45 karya inovasi mahasiswa dipamerkan dalam expo tahun ini, mulai dari prototipe bangunan rawa, sistem monitoring energi terbarukan, alat berat simulator, hingga aplikasi kota cerdas berbasis Internet of Things. Setiap karya merupakan hasil kolaborasi mahasiswa lintas jurusan dengan dosen pembimbing serta mitra industri.',
                    'Selain pameran karya, tersedia 30 stan rekrutmen dan konsultasi karier dari perusahaan mitra di sektor konstruksi, pertambangan, manufaktur, perbankan syariah, dan teknologi informasi. Pengunjung dapat mengikuti sesi wawancara kerja langsung, klinik penulisan CV, serta talkshow kesiapan kerja lulusan vokasi.',
                    'Direktur POLIBAN menyampaikan bahwa Innovation & Career Expo merupakan bagian dari komitmen institusi dalam menjembatani dunia pendidikan vokasi dengan kebutuhan nyata industri. Melalui kegiatan ini, mahasiswa memperoleh umpan balik langsung dari praktisi mengenai relevansi kompetensi yang mereka kuasai.',
                    'Rangkaian expo berlangsung selama tiga hari dan terbuka untuk siswa sekolah menengah, mahasiswa, alumni, serta masyarakat umum. Panitia mencatat ribuan pengunjung hadir pada hari pertama, sekaligus menandai tingginya antusiasme terhadap pendidikan vokasi dan peluang karier di Kalimantan Selatan.',
                ],
            ],
            [
                'slug' => 'poliban-raih-5-penghargaan-anugerah-diktisaintek-2026',
                'title' => 'POLIBAN Raih 5 Penghargaan Anugerah DIKTISAINTEK 2026',
                'excerpt' => 'Kemdiktisaintek memberikan apresiasi atas kinerja tata kelola perguruan tinggi, kerja sama industri, dan keterbukaan informasi publik POLIBAN.',
                'card_excerpt' => 'Capaian tata kelola perguruan tinggi vokasi, riset terapan, dan kemitraan industri terbaik tingkat nasional.',
                'category' => 'Prestasi',
                'rubric' => 'Institusi',
                'author' => 'Humas POLIBAN',
                'date' => '2026-12-09',
                'image' => 'images/berita_prestasi.jpg',
                'alt' => 'Anugerah DIKTISAINTEK 2026',
                'content' => [
                    'Politeknik Negeri Banjarmasin berhasil meraih lima penghargaan dalam malam puncak Anugerah DIKTISAINTEK 2026 yang digelar Kementerian Pendidikan Tinggi, Sains, dan Teknologi. Penghargaan tersebut mencakup kategori tata kelola perguruan tinggi, kerja sama industri, publikasi ilmiah terapan, keterbukaan informasi publik, dan layanan kemahasiswaan.',
                    'Capaian ini merupakan hasil kerja kolektif seluruh sivitas akademika POLIBAN dalam memperkuat tata kelola yang transparan, akuntabel, dan berorientasi pada mutu layanan. Penilaian dilakukan melalui evaluasi indikator kinerja utama, verifikasi dokumen, serta kunjungan lapangan tim penilai nasional.',
                    'Salah satu sorotan penilai adalah model kemitraan industri POLIBAN yang melibatkan perusahaan nasional dan multinasional dalam penyusunan kurikulum, program magang bersertifikat, serta penyediaan dosen praktisi. Model ini dinilai efektif meningkatkan kesiapan kerja lulusan.',
                    'Penghargaan serupa juga mendorong penguatan riset terapan dan pengabdian kepada masyarakat yang berorientasi pada kebutuhan daerah, khususnya sektor infrastruktur lahan basah, energi terbarukan, dan transformasi digital usaha mikro.',
                    'Direktur POLIBAN menegaskan bahwa prestasi ini menjadi motivasi untuk terus berbenah dan mempertahankan kualitas layanan pendidikan vokasi. Institusi berkomitmen menjadikan setiap penghargaan sebagai landasan perbaikan berkelanjutan bagi mahasiswa, dosen, tenaga kependidikan, dan masyarakat.',
                ],
            ],
            [
                'slug' => 'prodi-d4-teknik-bangunan-rawa-masuk-rumpun-rekayasa-sipil',
                'title' => 'Prodi D4 Teknik Bangunan Rawa Resmi Masuk Rumpun Ilmu Rekayasa Sipil',
                'excerpt' => 'Penyetaraan rumpun keilmuan ini memperluas peluang karier lulusan di sektor konstruksi infrastruktur nasional dan instansi pemerintah.',
                'card_excerpt' => 'Penyetaraan rumpun keilmuan ini memperluas peluang karier lulusan di sektor konstruksi infrastruktur nasional dan instansi pemerintah.',
                'category' => 'Akademik',
                'rubric' => 'Teknik Sipil',
                'author' => 'Humas POLIBAN',
                'date' => '2026-12-04',
                'image' => 'images/prodi_sipil.jpg',
                'alt' => 'Prodi D4 Teknik Bangunan Rawa',
                'content' => [
                    'Program Studi D4 Teknik Bangunan Rawa Politeknik Negeri Banjarmasin resmi ditetapkan berada dalam rumpun ilmu rekayasa sipil. Penetapan ini memperkuat posisi program studi khas Kalimantan tersebut dalam ekosistem pendidikan vokasi bidang teknik sipil nasional.',
                    'Kurikulum Teknik Bangunan Rawa dirancang untuk menjawab tantangan pembangunan di wilayah lahan basah, mencakup rekayasa struktur bangunan di atas tanah lunak, geoteknik rawa, hidrologi, serta pengelolaan tata air dan lingkungan gambut.',
                    'Dengan penyetaraan rumpun keilmuan ini, lulusan memperoleh pengakuan yang lebih luas dalam seleksi jabatan teknis di instansi pemerintah, proyek infrastruktur nasional, konsultan perencana, maupun kontraktor konstruksi.',
                    'Program studi juga terus memperkuat kolaborasi riset terapan dan praktik kerja lapangan bersama balai penelitian, pemerintah daerah, serta perusahaan konstruksi yang bergerak di kawasan lahan basah.',
                    'Ketua Jurusan Teknik Sipil dan Kebumian menyambut baik penetapan tersebut dan menargetkan peningkatan capaian akreditasi serta jumlah kerja sama industri pada tahun akademik berikutnya.',
                ],
            ],
            [
                'slug' => 'mahasiswa-teknik-elektro-borong-juara-kmipn-viii-2026',
                'title' => 'Mahasiswa Teknik Elektro Borong Juara di KMIPN VIII Tahun 2026',
                'excerpt' => 'Tim inovasi mahasiswa POLIBAN berhasil meraih medali emas kategori Internet of Things dan Smart City pada Kompetisi Mahasiswa Informatika Politeknik Nasional.',
                'card_excerpt' => 'Tim inovasi mahasiswa POLIBAN berhasil meraih medali emas kategori Internet of Things dan Smart City pada Kompetisi Mahasiswa Informatika Politeknik Nasional.',
                'category' => 'Kemahasiswaan',
                'rubric' => 'Teknik Elektro',
                'author' => 'Humas POLIBAN',
                'date' => '2026-11-28',
                'image' => 'images/prodi_elektro.jpg',
                'alt' => 'Prestasi Mahasiswa KMIPN VIII',
                'content' => [
                    'Tim mahasiswa Jurusan Teknik Elektro Politeknik Negeri Banjarmasin berhasil memborong gelar juara pada Kompetisi Mahasiswa Informatika Politeknik Nasional (KMIPN) VIII Tahun 2026. Tim POLIBAN meraih medali emas pada kategori Internet of Things dan Smart City serta medali perak pada kategori keamanan informasi.',
                    'Karya yang dilombakan adalah sistem pemantauan kualitas air dan pengendalian pintu air berbasis sensor untuk permukiman tepi sungai. Solusi ini memanfaatkan jaringan sensor nirkabel, dasbor analitik waktu nyata, serta notifikasi dini melalui aplikasi seluler.',
                    'Proses pengembangan dilakukan selama lebih dari enam bulan melalui program bimbingan intensif di laboratorium informatika dan otomasi. Mahasiswa melakukan uji lapangan bersama mitra pemerintah daerah untuk memastikan sistem dapat beroperasi pada kondisi jaringan yang terbatas.',
                    'Pelatih tim menyatakan bahwa keberhasilan ini tidak lepas dari budaya belajar berbasis proyek yang diterapkan di POLIBAN. Mahasiswa dibiasakan bekerja dalam tim multidisiplin, memahami kebutuhan pengguna, dan mendokumentasikan solusi secara profesional.',
                    'Prestasi tersebut melengkapi daftar capaian mahasiswa POLIBAN di ajang nasional tahun ini dan menjadi bekal berharga bagi peserta untuk mengikuti kompetisi serupa pada tingkat regional maupun internasional.',
                ],
            ],
            [
                'slug' => 'poliban-teken-mou-dengan-lima-perusahaan-mitra',
                'title' => 'Perkuat Sinergi Industri, POLIBAN Teken MoU dengan Lima Perusahaan Mitra',
                'excerpt' => 'Kerja sama meliputi program magang industri bersertifikat, dosen praktisi, serta penyelarasan kurikulum vokasi alat berat dan energi.',
                'card_excerpt' => 'Kerja sama meliputi program magang industri bersertifikat, dosen praktisi, serta penyelarasan kurikulum vokasi alat berat dan energi.',
                'category' => 'Kerja Sama',
                'rubric' => 'Kemitraan',
                'author' => 'Humas POLIBAN',
                'date' => '2026-11-17',
                'image' => 'images/prodi_mesin.jpg',
                'alt' => 'Penandatanganan MoU Mitra Industri',
                'content' => [
                    'Politeknik Negeri Banjarmasin menandatangani nota kesepahaman atau Memorandum of Understanding (MoU) dengan lima perusahaan mitra industri dalam upaya memperkuat sinergi pendidikan vokasi dan dunia kerja. Penandatanganan berlangsung di ruang rapat utama kampus.',
                    'Lingkup kerja sama mencakup penyelenggaraan magang industri bersertifikat, penempatan dosen praktisi dari perusahaan, penyelarasan kurikulum pada program studi alat berat, otomotif, energi, dan informatika, serta peluang penelitian terapan bersama.',
                    'Perusahaan mitra akan terlibat langsung dalam proses pembelajaran melalui kuliah tamu, bimbingan proyek akhir, dan penyediaan studi kasus nyata dari lapangan. Mahasiswa berkesempatan memperoleh pengalaman kerja serta sertifikasi kompetensi yang diakui industri.',
                    'Selain kerja sama akademik, para mitra juga membuka jalur rekrutmen khusus bagi lulusan POLIBAN dan mendukung pengembangan laboratorium melalui hibah peralatan praktik serta teknologi terbaru.',
                    'Wakil Direktur Bidang Akademik menyampaikan bahwa kemitraan ini merupakan wujud nyata penerapan prinsip link and match. Evaluasi pelaksanaan kerja sama akan dilakukan secara berkala setiap semester untuk memastikan manfaat dirasakan semua pihak.',
                ],
            ],
            [
                'slug' => 'upa-perpustakaan-poliban-dorong-pemanfaatan-e-jurnal-cambridge',
                'title' => 'UPA Perpustakaan POLIBAN Dorong Pemanfaatan E-Jurnal Cambridge',
                'excerpt' => 'Seluruh sivitas akademika kini dapat mengakses ribuan referensi ilmiah internasional untuk mendukung penelitian terapan dan tugas akhir.',
                'card_excerpt' => 'Seluruh sivitas akademika kini dapat mengakses ribuan referensi ilmiah internasional untuk mendukung penelitian terapan dan tugas akhir.',
                'category' => 'Riset & Literasi',
                'rubric' => 'Perpustakaan',
                'author' => 'Humas POLIBAN',
                'date' => '2026-11-05',
                'image' => 'images/fasilitas_perpustakaan.jpg',
                'alt' => 'Pemanfaatan E-Jurnal Cambridge',
                'content' => [
                    'Unit Penunjang Akademik (UPA) Perpustakaan Politeknik Negeri Banjarmasin menggencarkan sosialisasi pemanfaatan koleksi E-Jurnal Cambridge kepada mahasiswa dan dosen. Layanan ini memberikan akses terhadap ribuan artikel ilmiah internasional bidang teknik, teknologi, bisnis, dan ilmu terapan.',
                    'Sosialisasi dilakukan melalui klinik literasi informasi yang membahas teknik pencarian kata kunci, penggunaan operator pencarian lanjutan, pengelolaan sitasi, serta etika penggunaan referensi ilmiah.',
                    'Pustakawan POLIBAN juga mendampingi mahasiswa tingkat akhir dalam menyusun kajian pustaka dan menentukan celah penelitian yang relevan dengan topik tugas akhir. Kegiatan berlangsung di ruang diskusi digital perpustakaan setiap pekan.',
                    'Selain akses jurnal internasional, perpustakaan menyediakan repositori institusi yang memuat karya ilmiah, laporan praktik kerja lapangan, dan tugas akhir mahasiswa. Koleksi ini dapat diakses secara terbuka untuk mendukung penyebaran pengetahuan.',
                    'Kepala UPA Perpustakaan berharap pemanfaatan sumber daya ilmiah ini meningkat seiring bertambahnya program literasi informasi dan kolaborasi dengan program studi di lingkungan POLIBAN.',
                ],
            ],
            [
                'slug' => 'wisuda-poliban-xxxvii-kukuhkan-1120-lulusan',
                'title' => 'Wisuda POLIBAN XXXVII Kukuhkan 1.120 Lulusan Ahli Madya dan Sarjana Terapan',
                'excerpt' => 'Lebih dari 65% wisudawan telah terserap dunia kerja dan berwirausaha sebelum prosesi pengukuhan berlangsung di Auditorium POLIBAN.',
                'card_excerpt' => 'Lebih dari 65% wisudawan telah terserap dunia kerja dan berwirausaha sebelum prosesi pengukuhan berlangsung di Auditorium POLIBAN.',
                'category' => 'Wisuda',
                'rubric' => 'Akademik',
                'author' => 'Humas POLIBAN',
                'date' => '2026-09-22',
                'image' => 'images/fasilitas_auditorium.jpg',
                'alt' => 'Wisuda POLIBAN XXXVII',
                'content' => [
                    'Politeknik Negeri Banjarmasin menggelar prosesi Wisuda XXXVII di Auditorium Kampus dengan mengukuhkan 1.120 lulusan program Diploma III dan Sarjana Terapan. Prosesi berlangsung khidmat dan dihadiri keluarga wisudawan, mitra industri, serta jajaran pimpinan kampus.',
                    'Dalam laporan akademik disebutkan bahwa lebih dari 65% wisudawan telah terserap dunia kerja, melanjutkan usaha, atau berwirausaha sebelum prosesi wisuda berlangsung. Angka ini mencerminkan efektivitas pembelajaran berbasis praktik dan kemitraan industri.',
                    'Beberapa lulusan terbaik memperoleh penghargaan khusus atas capaian akademik, prestasi non-akademik, serta kontribusi dalam program pengabdian masyarakat. Penghargaan diserahkan langsung oleh Direktur POLIBAN di hadapan tamu undangan.',
                    'Direktur dalam sambutannya berpesan agar para lulusan menjaga integritas, terus meningkatkan kompetensi melalui sertifikasi profesi, dan berkontribusi aktif bagi pembangunan daerah. Lulusan juga diajak untuk tetap terhubung dengan almamater melalui ikatan alumni dan program pengembangan karier.',
                    'Rangkaian wisuda dilanjutkan dengan sesi foto bersama dan bursa kerja mini yang diikuti sejumlah perusahaan mitra untuk menjaring lulusan terbaik secara langsung.',
                ],
            ],
            [
                'slug' => 'pelatihan-k3-mahasiswa-teknik-mesin',
                'title' => 'Pelatihan Keselamatan dan Kesehatan Kerja (K3) bagi Mahasiswa Teknik Mesin',
                'excerpt' => 'Mahasiswa dibekali pemahaman identifikasi bahaya, penggunaan alat pelindung diri, dan budaya kerja aman di bengkel serta proyek industri.',
                'card_excerpt' => 'Mahasiswa dibekali pemahaman identifikasi bahaya, penggunaan alat pelindung diri, dan budaya kerja aman di bengkel serta proyek industri.',
                'category' => 'Kemahasiswaan',
                'rubric' => 'Teknik Mesin',
                'author' => 'Humas POLIBAN',
                'date' => '2026-08-18',
                'image' => 'images/prodi_mesin.jpg',
                'alt' => 'Pelatihan K3 Mahasiswa Teknik Mesin',
                'content' => [
                    'Jurusan Teknik Mesin Politeknik Negeri Banjarmasin menyelenggarakan pelatihan Keselamatan dan Kesehatan Kerja (K3) bagi mahasiswa semester atas sebagai bekal memasuki praktik bengkel dan magang industri.',
                    'Materi pelatihan mencakup identifikasi bahaya dan penilaian risiko, penggunaan alat pelindung diri, prosedur kerja aman di sekitar mesin perkakas, penanganan bahan kimia, serta tanggap darurat kebakaran.',
                    'Selain teori di kelas, mahasiswa mengikuti simulasi inspeksi keselamatan di bengkel manufaktur dan alat berat. Peserta diajak menyusun daftar periksa keselamatan dan mempraktikkan prosedur penguncian serta penandaan mesin sebelum perawatan.',
                    'Kegiatan ini menghadirkan instruktur dari mitra industri yang berbagi pengalaman lapangan mengenai pentingnya disiplin K3 dalam menekan angka kecelakaan kerja.',
                    'Melalui pelatihan ini, mahasiswa diharapkan memiliki kesadaran keselamatan yang kuat dan mampu menerapkan budaya kerja aman sejak menjadi mahasiswa hingga memasuki dunia kerja profesional.',
                ],
            ],
            [
                'slug' => 'poliban-dan-bei-gelar-sekolah-pasar-modal',
                'title' => 'POLIBAN dan BEI Gelar Sekolah Pasar Modal bagi Mahasiswa Akuntansi dan Bisnis Digital',
                'excerpt' => 'Kegiatan literasi keuangan ini memperkenalkan instrumen investasi, analisis fundamental, dan tata kelola pasar modal kepada mahasiswa.',
                'card_excerpt' => 'Kegiatan literasi keuangan ini memperkenalkan instrumen investasi, analisis fundamental, dan tata kelola pasar modal kepada mahasiswa.',
                'category' => 'Kerja Sama',
                'rubric' => 'Akuntansi & Bisnis',
                'author' => 'Humas POLIBAN',
                'date' => '2026-07-25',
                'image' => 'images/prodi_akuntansi.jpg',
                'alt' => 'Sekolah Pasar Modal POLIBAN dan BEI',
                'content' => [
                    'Politeknik Negeri Banjarmasin bekerja sama dengan Bursa Efek Indonesia (BEI) menggelar Sekolah Pasar Modal bagi mahasiswa Jurusan Akuntansi dan Administrasi Bisnis. Program ini bertujuan meningkatkan literasi keuangan dan pemahaman investasi sejak dini.',
                    'Peserta mempelajari jenis-jenis instrumen pasar modal, mekanisme perdagangan saham, analisis fundamental dan teknikal, serta prinsip tata kelola perusahaan yang baik. Materi disampaikan oleh praktisi pasar modal dan akademisi.',
                    'Melalui Galeri Investasi POLIBAN, mahasiswa juga berkesempatan melakukan simulasi transaksi dan membentuk kelompok belajar analisis saham. Kegiatan ini menjadi wadah praktik langsung di luar kelas.',
                    'Pihak BEI mengapresiasi antusiasme mahasiswa POLIBAN dan berharap program serupa dapat menjangkau lebih banyak civitas akademika pada semester berikutnya.',
                    'Kepala Program Studi menegaskan bahwa literasi keuangan merupakan kompetensi penting bagi lulusan bidang akuntansi dan bisnis digital yang akan bekerja di sektor keuangan maupun berwirausaha.',
                ],
            ],
        ];

        return array_map(function (array $item): array {
            $item['date_long'] = $this->formatTanggal($item['date'], 'long');
            $item['date_short'] = $this->formatTanggal($item['date'], 'short');
            $item['date_upper'] = $this->formatTanggal($item['date'], 'upper');
            $item['card_title'] = $item['card_title'] ?? $item['title'];
            $item['card_excerpt'] = $item['card_excerpt'] ?? $item['excerpt'];
            $item['reading_time'] = max(2, (int) ceil(str_word_count(implode(' ', $item['content'])) / 180));

            return $item;
        }, $raw);
    }

    private function agendaItems(): array
    {
        return [
            [
                'id' => 'seminar-nasional-sains-terapan-2026',
                'day' => '18',
                'month_year' => 'DES 2026',
                'category' => 'seminar',
                'category_label' => 'Seminar',
                'badge_variant' => 'neutral',
                'time' => '09.00 – 12.30 WITA',
                'title' => 'Seminar Nasional Sains Terapan & Infrastruktur Lahan Basah 2026',
                'meta' => 'Lokasi: Auditorium POLIBAN • Pembicara: Akademisi & Praktisi Konstruksi Nasional',
                'cta_label' => 'Daftar Seminar',
                'cta_icon' => 'event_available',
                'cta_variant' => 'accent',
            ],
            [
                'id' => 'workshop-ai-5d-bim-master-challenge',
                'day' => '22',
                'month_year' => 'DES 2026',
                'category' => 'workshop',
                'category_label' => 'Workshop',
                'badge_variant' => 'accent',
                'time' => '08.30 – 16.00 WITA',
                'title' => 'Workshop AI & 5D BIM Master Challenge untuk Mahasiswa Teknik Sipil',
                'meta' => 'Lokasi: Lab Komputer Gedung Teknik Sipil • Terbuka untuk Mahasiswa Semester 3–7',
                'cta_label' => 'Lihat Panduan',
                'cta_icon' => 'build',
                'cta_variant' => 'outline',
            ],
            [
                'id' => 'seleksi-internal-kompetisi-jembatan-indonesia',
                'day' => '12',
                'month_year' => 'JAN 2027',
                'category' => 'lomba',
                'category_label' => 'Lomba',
                'badge_variant' => 'neutral',
                'time' => '08.00 – 17.00 WITA',
                'title' => 'Seleksi Internal Kompetisi Jembatan Indonesia & Kontes Robotika POLIBAN',
                'meta' => 'Lokasi: Student Center & Workshop Terpadu • Pendaftaran Tim Ditutup 5 Januari 2027',
                'cta_label' => 'Daftarkan Tim',
                'cta_icon' => 'emoji_events',
                'cta_variant' => 'accent',
            ],
            [
                'id' => 'talk-show-kewirausahaan-muda-pmw',
                'day' => '20',
                'month_year' => 'JAN 2027',
                'category' => 'mahasiswa',
                'category_label' => 'Kegiatan Mahasiswa',
                'badge_variant' => 'accent',
                'time' => '13.30 – 16.30 WITA',
                'title' => 'Talk Show Kewirausahaan Muda & Sosialisasi Program Mahasiswa Wirausaha (PMW)',
                'meta' => 'Lokasi: Ruang Serbaguna Gedung Administrasi Bisnis • Penyelenggara: BEM & Inkubator Bisnis',
                'cta_label' => 'Info Kegiatan',
                'cta_icon' => 'groups',
                'cta_variant' => 'outline',
            ],
            [
                'id' => 'uji-sertifikasi-kompetensi-bnsp',
                'day' => '04',
                'month_year' => 'FEB 2027',
                'category' => 'workshop',
                'category_label' => 'Workshop',
                'badge_variant' => 'accent',
                'time' => '09.00 – 15.00 WITA',
                'title' => 'Uji Sertifikasi Kompetensi BNSP Skema Teknisi Akuntansi & Jaringan Komputer',
                'meta' => 'Lokasi: LSP P1 Politeknik Negeri Banjarmasin • Wajib bagi Mahasiswa Tingkat Akhir',
                'cta_label' => 'Cek Persyaratan',
                'cta_icon' => 'verified',
                'cta_variant' => 'outline',
            ],
        ];
    }

    private function formatTanggal(string $iso, string $format = 'long'): string
    {
        $bulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        [$tahun, $angkaBulan, $hari] = array_map('intval', explode('-', $iso));
        $namaBulan = $bulan[$angkaBulan] ?? '';

        return match ($format) {
            'short' => sprintf('%02d %s %d', $hari, mb_substr($namaBulan, 0, 3), $tahun),
            'upper' => mb_strtoupper(sprintf('%02d %s %d', $hari, $namaBulan, $tahun)),
            default => sprintf('%02d %s %d', $hari, $namaBulan, $tahun),
        };
    }
}
