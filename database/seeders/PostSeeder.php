<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class PostSeeder extends Seeder
{
    /**
     * Isi data berita dan pengumuman kampus.
     */
    public function run(): void
    {
        $authorId = User::where('role', User::ROLE_ADMIN)->orderBy('id')->value('id');

        if ($authorId === null) {
            $this->call(AdminUserSeeder::class);
            $authorId = User::where('role', User::ROLE_ADMIN)->orderBy('id')->value('id');
        }

        if ($authorId === null) {
            throw new RuntimeException('Penulis berita tidak tersedia. Jalankan AdminUserSeeder terlebih dahulu.');
        }

        foreach ($this->news() as $index => $item) {
            Post::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'author_id' => $authorId,
                    'type' => Post::TYPE_NEWS,
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'body' => implode("\n\n", $item['content']),
                    'category' => $item['category'],
                    'image' => $item['image'],
                    'image_alt' => $item['image_alt'],
                    'is_featured' => $index === 0,
                    'published_at' => $item['date'].' 08:00:00',
                ]
            );
        }

        foreach ($this->announcements() as $item) {
            Post::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'author_id' => $authorId,
                    'type' => Post::TYPE_ANNOUNCEMENT,
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'body' => $item['body'],
                    'category' => $item['category'],
                    'image' => null,
                    'image_alt' => null,
                    'is_featured' => false,
                    'published_at' => $item['date'].' 08:00:00',
                ]
            );
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function news(): array
    {
        return [
            [
                'slug' => 'gubernur-kalsel-kunjungi-innovation-career-expo-poliban-2026',
                'title' => 'Gubernur Kalimantan Selatan Kunjungi Innovation & Career Expo POLIBAN 2026',
                'excerpt' => 'Ajang tahunan Innovation & Career Expo POLIBAN 2026 resmi dibuka bersama jajaran Forkopimda Kalimantan Selatan, menampilkan 45 karya inovasi teknologi terapan mahasiswa dan 30 stan rekrutmen mitra industri.',
                'category' => 'Kemahasiswaan',
                'date' => '2026-12-09',
                'image' => 'images/berita_expo.jpg',
                'image_alt' => 'Innovation and Career Expo POLIBAN 2026',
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
                'category' => 'Prestasi',
                'date' => '2026-12-09',
                'image' => 'images/berita_prestasi.jpg',
                'image_alt' => 'Anugerah DIKTISAINTEK 2026',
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
                'category' => 'Akademik',
                'date' => '2026-12-04',
                'image' => 'images/prodi_sipil.jpg',
                'image_alt' => 'Prodi D4 Teknik Bangunan Rawa',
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
                'category' => 'Kemahasiswaan',
                'date' => '2026-11-28',
                'image' => 'images/prodi_elektro.jpg',
                'image_alt' => 'Prestasi Mahasiswa KMIPN VIII',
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
                'category' => 'Kerja Sama',
                'date' => '2026-11-17',
                'image' => 'images/prodi_mesin.jpg',
                'image_alt' => 'Penandatanganan MoU Mitra Industri',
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
                'category' => 'Riset & Literasi',
                'date' => '2026-11-05',
                'image' => 'images/fasilitas_perpustakaan.jpg',
                'image_alt' => 'Pemanfaatan E-Jurnal Cambridge',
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
                'category' => 'Wisuda',
                'date' => '2026-09-22',
                'image' => 'images/fasilitas_auditorium.jpg',
                'image_alt' => 'Wisuda POLIBAN XXXVII',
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
                'category' => 'Kemahasiswaan',
                'date' => '2026-08-18',
                'image' => 'images/prodi_mesin.jpg',
                'image_alt' => 'Pelatihan K3 Mahasiswa Teknik Mesin',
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
                'category' => 'Kerja Sama',
                'date' => '2026-07-25',
                'image' => 'images/prodi_akuntansi.jpg',
                'image_alt' => 'Sekolah Pasar Modal POLIBAN dan BEI',
                'content' => [
                    'Politeknik Negeri Banjarmasin bekerja sama dengan Bursa Efek Indonesia (BEI) menggelar Sekolah Pasar Modal bagi mahasiswa Jurusan Akuntansi dan Administrasi Bisnis. Program ini bertujuan meningkatkan literasi keuangan dan pemahaman investasi sejak dini.',
                    'Peserta mempelajari jenis-jenis instrumen pasar modal, mekanisme perdagangan saham, analisis fundamental dan teknikal, serta prinsip tata kelola perusahaan yang baik. Materi disampaikan oleh praktisi pasar modal dan akademisi.',
                    'Melalui Galeri Investasi POLIBAN, mahasiswa juga berkesempatan melakukan simulasi transaksi dan membentuk kelompok belajar analisis saham. Kegiatan ini menjadi wadah praktik langsung di luar kelas.',
                    'Pihak BEI mengapresiasi antusiasme mahasiswa POLIBAN dan berharap program serupa dapat menjangkau lebih banyak civitas akademika pada semester berikutnya.',
                    'Kepala Program Studi menegaskan bahwa literasi keuangan merupakan kompetensi penting bagi lulusan bidang akuntansi dan bisnis digital yang akan bekerja di sektor keuangan maupun berwirausaha.',
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function announcements(): array
    {
        return [
            [
                'slug' => 'penetapan-prodi-d4-teknik-bangunan-rawa-serumpun-teknik-sipil',
                'title' => 'Penetapan Prodi D4 Teknik Bangunan Rawa Serumpun Teknik Sipil',
                'excerpt' => 'Penetapan Prodi D4 Teknik Bangunan Rawa ke dalam rumpun ilmu rekayasa sipil bagi seluruh sivitas akademika.',
                'category' => 'Akademik',
                'date' => '2026-12-04',
                'body' => 'Diberitahukan kepada seluruh sivitas akademika Politeknik Negeri Banjarmasin bahwa Program Studi D4 Teknik Bangunan Rawa resmi ditetapkan berada dalam rumpun ilmu rekayasa sipil. Penetapan ini berlaku untuk seluruh layanan akademik dan administrasi terkait.',
            ],
            [
                'slug' => 'jadwal-sosialisasi-jalur-snbp-snbt-mandiri-poliban-2027',
                'title' => 'Jadwal Sosialisasi Jalur SNBP, SNBT, dan Mandiri POLIBAN 2027',
                'excerpt' => 'Informasi jadwal sosialisasi penerimaan mahasiswa baru POLIBAN tahun akademik 2027/2028 melalui jalur SNBP, SNBT, dan Mandiri.',
                'category' => 'PMB',
                'date' => '2026-11-25',
                'body' => 'Panitia Penerimaan Mahasiswa Baru POLIBAN mengundang siswa sekolah menengah, orang tua, dan guru BK untuk mengikuti sosialisasi jalur SNBP, SNBT, dan Mandiri tahun 2027. Jadwal dan lokasi kegiatan akan diumumkan secara berkala melalui portal resmi POLIBAN.',
            ],
            [
                'slug' => 'pengumuman-seleksi-penerimaan-cpns-kemdiktisaintek-poliban',
                'title' => 'Pengumuman Seleksi Penerimaan CPNS Kemdiktisaintek Lingkungan POLIBAN',
                'excerpt' => 'Pengumuman resmi seleksi penerimaan Calon Pegawai Negeri Sipil (CPNS) Kemdiktisaintek di lingkungan Politeknik Negeri Banjarmasin.',
                'category' => 'Kepegawaian',
                'date' => '2026-11-17',
                'body' => 'Sehubungan dengan seleksi penerimaan Calon Pegawai Negeri Sipil (CPNS) Kementerian Pendidikan Tinggi, Sains, dan Teknologi, pelamar dapat menyimak informasi formasi, persyaratan, dan tahapan seleksi di lingkungan Politeknik Negeri Banjarmasin melalui laman resmi seleksi nasional.',
            ],
            [
                'slug' => 'pendaftaran-program-rpl-mitra-industri',
                'title' => 'Pendaftaran Program Rekognisi Pembelajaran Lampau (RPL) Mitra Industri',
                'excerpt' => 'Dibuka pendaftaran Program Rekognisi Pembelajaran Lampau (RPL) bagi mitra industri yang ingin melanjutkan pendidikan vokasi di POLIBAN.',
                'category' => 'RPL',
                'date' => '2026-11-10',
                'body' => 'Politeknik Negeri Banjarmasin membuka pendaftaran Program Rekognisi Pembelajaran Lampau (RPL) bagi mitra industri. Program ini memberikan kesempatan pengakuan atas pembelajaran dan pengalaman kerja sebelumnya untuk melanjutkan pendidikan pada program studi terapan yang relevan.',
            ],
        ];
    }
}
