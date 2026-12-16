<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'portal.admin.email' => 'admin.uji@poliban.ac.id',
            'portal.admin.password' => 'RahasiaAdmin2026!',
        ]);

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public static function publicPagesProvider(): array
    {
        return [
            'beranda' => ['/', 'Pendidikan Vokasi Unggul dan Berdaya Saing di Sains Terapan'],
            'profil' => ['/profil', 'Profil Politeknik Negeri Banjarmasin'],
            'program studi' => ['/program-studi', 'Daftar Program Studi'],
            'fasilitas' => ['/fasilitas', 'Fasilitas Kampus POLIBAN'],
            'berita' => ['/berita', 'Berita & Publikasi Kampus'],
            'agenda' => ['/agenda', 'Agenda Kegiatan Kampus'],
        ];
    }

    #[DataProvider('publicPagesProvider')]
    public function test_halaman_publik_dapat_diakses_dan_memiliki_navigasi_serta_footer(string $path, string $heading): void
    {
        $response = $this->get($path);

        $response->assertOk();
        $response->assertSee($heading);
        $response->assertSee('Navigasi Utama');
        $response->assertSee('Navigasi Portal');
        $response->assertSee('2026 Politeknik Negeri Banjarmasin. Hak Cipta Dilindungi.');
        $response->assertSee('mobile-nav');
    }

    public function test_beranda_menampilkan_hero_slider_dan_seluruh_section(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('x-data="heroSlider(3)"', false);
        $response->assertSee('aria-roledescription="carousel"', false);
        $response->assertSee('Slide sebelumnya');
        $response->assertSee('Slide berikutnya');
        $response->assertSee('SAMBUTAN PIMPINAN KAMPUS');
        $response->assertSee('Informasi Program Studi');
        $response->assertSee('Berita Terbaru');
        $response->assertSee('Pengumuman');
        $response->assertSee('Fasilitas Kampus Modern');
        $response->assertSee('Testimoni Lulusan & Mitra Industri');
        $response->assertSee('Jelajahi Program Studi');
        $response->assertSee('Info PMB 2026');
        $response->assertSee('Jurusan Utama');
        $response->assertSee('Program Studi');
        $response->assertSee('Fasilitas Kampus');
        $response->assertSee('Agenda Kegiatan');
        $response->assertSee('Lihat Semua 9 Prodi');
    }

    public function test_beranda_menampilkan_empat_jurusan_dan_empat_pengumuman_dari_database(): void
    {
        $response = $this->get('/');
        $html = $response->getContent();

        $response->assertSee('Teknik Sipil & Kebumian');
        $response->assertSee('Teknik Mesin');
        $response->assertSee('Teknik Elektro');
        $response->assertSee('Akuntansi & Administrasi Bisnis');
        $response->assertSee(route('announcements.show', 'penetapan-prodi-d4-teknik-bangunan-rawa-serumpun-teknik-sipil'), false);
        $this->assertSame(4, substr_count($html, 'Detail jurusan'));
        $this->assertSame(4, substr_count($html, 'rounded-md bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary'));
    }

    public function test_halaman_profil_menampilkan_visi_misi_dan_tujuan(): void
    {
        $response = $this->get('/profil');

        $response->assertOk();
        $response->assertSee('Sejarah & Identitas Kampus Vokasi');
        $response->assertSee('VISI POLIBAN');
        $response->assertSee('Menjadi Lembaga Pendidikan Tinggi Vokasi yang Berkualitas dan Unggul dalam Sains Terapan.');
        $response->assertSee('Misi Institusi');
        $response->assertSee('Tujuan Strategis');
        $response->assertSee('1987');
    }

    public function test_halaman_program_studi_menampilkan_tab_filter_dan_sembilan_kartu(): void
    {
        $response = $this->get('/program-studi');
        $html = $response->getContent();

        $response->assertOk();
        $response->assertSee('x-data="programFilter(', false);
        $response->assertSee('role="tablist"', false);
        $response->assertSee('Semua Jurusan');
        $response->assertSee('Teknik Sipil & Kebumian');
        $response->assertSee('Akuntansi & Administrasi Bisnis');
        $response->assertSee('Teknik Rekayasa Konstruksi Jalan & Jembatan');
        $response->assertSee('Teknologi Rekayasa Pembangkit Energi');
        $this->assertSame(9, substr_count($html, 'class="prodi-card'));
        $this->assertSame(9, substr_count($html, 'data-dept="'));
    }

    public function test_halaman_fasilitas_menampilkan_enam_kartu(): void
    {
        $response = $this->get('/fasilitas');
        $html = $response->getContent();

        $response->assertOk();
        $response->assertSee('UPA Perpustakaan & E-Library');
        $response->assertSee('Bengkel Manufaktur & Alat Berat');
        $response->assertSee('Lab Otomasi, Energi & Informatika');
        $response->assertSee('Lab Uji Material & Survei Geomatika');
        $response->assertSee('Auditorium & Gedung Serbaguna');
        $response->assertSee('Galeri Investasi & Mini Bank Syariah');
        $this->assertSame(6, substr_count($html, 'h-52 object-cover'));
    }

    public function test_halaman_berita_menampilkan_artikel_unggulan_dan_enam_kartu_pada_halaman_pertama(): void
    {
        $response = $this->get('/berita');
        $html = $response->getContent();

        $response->assertOk();
        $response->assertSee('Berita Utama');
        $response->assertSee('Gubernur Kalimantan Selatan Kunjungi Innovation & Career Expo POLIBAN 2026');
        $response->assertSee('POLIBAN Raih 5 Penghargaan Anugerah DIKTISAINTEK 2026');
        $response->assertSee('Wisuda POLIBAN XXXVII Kukuhkan 1.120 Lulusan Ahli Madya dan Sarjana Terapan');
        $response->assertDontSee('Pelatihan Keselamatan dan Kesehatan Kerja (K3) bagi Mahasiswa Teknik Mesin');
        $this->assertSame(6, substr_count($html, 'Baca Berita'));
        $response->assertSee('page=2', false);
        $response->assertSee('Berikutnya');
    }

    public function test_halaman_berita_halaman_kedua_menampilkan_sisa_berita_dan_pagination(): void
    {
        $response = $this->get('/berita?page=2');

        $response->assertOk();
        $response->assertSee('Pelatihan Keselamatan dan Kesehatan Kerja (K3) bagi Mahasiswa Teknik Mesin');
        $response->assertSee('POLIBAN dan BEI Gelar Sekolah Pasar Modal bagi Mahasiswa Akuntansi dan Bisnis Digital');
        $response->assertDontSee('Berita Utama');
        $response->assertSee('Sebelumnya');
        $response->assertSee('Menampilkan');
    }

    public function test_pencarian_berita_menampilkan_hasil_yang_sesuai(): void
    {
        $response = $this->get('/berita?q=wisuda');

        $response->assertOk();
        $response->assertSee('Hasil pencarian untuk');
        $response->assertSee('Wisuda POLIBAN XXXVII Kukuhkan 1.120 Lulusan Ahli Madya dan Sarjana Terapan');
        $response->assertDontSee('POLIBAN Raih 5 Penghargaan Anugerah DIKTISAINTEK 2026');
        $response->assertSee('Reset');
    }

    public function test_pencarian_berita_tidak_peka_huruf_besar_kecil(): void
    {
        $response = $this->get('/berita?q=INNOVATION');

        $response->assertOk();
        $response->assertSee('Gubernur Kalimantan Selatan Kunjungi Innovation & Career Expo POLIBAN 2026');
        $response->assertSee('1');
        $response->assertSee('berita ditemukan');
    }

    public function test_pencarian_berita_tanpa_hasil_menampilkan_state_kosong(): void
    {
        $response = $this->get('/berita?q=kata-kunci-yang-tidak-ada-xyz');

        $response->assertOk();
        $response->assertSee('Berita tidak ditemukan');
        $response->assertSee('Lihat Semua Berita');
        $response->assertDontSee('Berita Utama');
        $response->assertDontSee('Baca Berita');
    }

    public function test_pencarian_berita_mempertahankan_query_pada_pagination(): void
    {
        $response = $this->get('/berita?q=poliban');

        $response->assertOk();
        $response->assertSee('Hasil pencarian untuk');
        $response->assertSee('q=poliban', false);
        $response->assertSee('page=2', false);

        $pageTwo = $this->get('/berita?q=poliban&page=2');
        $pageTwo->assertOk();
        $pageTwo->assertSee('Hasil pencarian untuk');
        $pageTwo->assertSee('Sebelumnya');
    }

    public function test_detail_berita_dapat_diakses_berdasarkan_slug(): void
    {
        $response = $this->get('/berita/gubernur-kalsel-kunjungi-innovation-career-expo-poliban-2026');

        $response->assertOk();
        $response->assertSee('Gubernur Kalimantan Selatan Kunjungi Innovation & Career Expo POLIBAN 2026');
        $response->assertSee('Administrator POLIBAN');
        $response->assertSee('Berita Terkait');
        $response->assertSee('Kembali ke Semua Berita');
        $response->assertSee('Aula Kampus Politeknik Negeri Banjarmasin');
    }

    public function test_detail_berita_dengan_slug_tidak_dikenal_menghasilkan_404(): void
    {
        $this->get('/berita/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_detail_pengumuman_dapat_diakses_berdasarkan_slug(): void
    {
        $response = $this->get('/pengumuman/penetapan-prodi-d4-teknik-bangunan-rawa-serumpun-teknik-sipil');

        $response->assertOk();
        $response->assertSee('PENGUMUMAN RESMI');
        $response->assertSee('Penetapan Prodi D4 Teknik Bangunan Rawa Serumpun Teknik Sipil');
        $response->assertSee('Pengumuman Lainnya');
        $response->assertSee('Kembali ke Beranda');
        $response->assertSee('Program Studi D4 Teknik Bangunan Rawa resmi ditetapkan');
        $response->assertDontSee('Berita Terkait');
    }

    public function test_slug_lintas_jenis_postingan_menghasilkan_404(): void
    {
        $this->get('/berita/penetapan-prodi-d4-teknik-bangunan-rawa-serumpun-teknik-sipil')->assertNotFound();
        $this->get('/pengumuman/gubernur-kalsel-kunjungi-innovation-career-expo-poliban-2026')->assertNotFound();
        $this->get('/pengumuman/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_halaman_agenda_menampilkan_tab_filter_dan_lima_agenda(): void
    {
        $response = $this->get('/agenda');
        $html = $response->getContent();

        $response->assertOk();
        $response->assertSee('role="tablist"', false);
        $response->assertSee('Semua Agenda');
        $response->assertSee('Kegiatan Mahasiswa');
        $response->assertSee('Seminar Nasional Sains Terapan & Infrastruktur Lahan Basah 2026');
        $response->assertSee('Workshop AI & 5D BIM Master Challenge untuk Mahasiswa Teknik Sipil');
        $response->assertSee('Daftar Seminar');
        $response->assertSee('Daftarkan Tim');
        $this->assertSame(5, substr_count($html, 'class="agenda-item'));
        $this->assertSame(5, substr_count($html, 'data-cat="'));
    }

    public function test_semua_route_publik_terdaftar(): void
    {
        $this->assertSame(url('/'), route('home'));
        $this->assertSame(url('/profil'), route('profile'));
        $this->assertSame(url('/program-studi'), route('study-programs'));
        $this->assertSame(url('/fasilitas'), route('facilities'));
        $this->assertSame(url('/berita'), route('news.index'));
        $this->assertSame(url('/agenda'), route('agenda'));
        $this->assertStringContainsString('/berita/', route('news.show', 'contoh-slug'));
        $this->assertStringContainsString('/pengumuman/', route('announcements.show', 'contoh-slug'));
    }
}
