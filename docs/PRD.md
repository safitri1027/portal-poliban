# PRD Portal Institusi Politeknik Negeri Banjarmasin

## 1. Latar Belakang dan Tujuan

Portal Institusi Politeknik Negeri Banjarmasin (POLIBAN) merupakan website resmi yang berfungsi sebagai pusat informasi kampus. Website ini bertujuan memudahkan calon mahasiswa, mahasiswa, orang tua, mitra, dan masyarakat umum dalam memperoleh informasi mengenai profil, program studi, fasilitas, berita, dan pengumuman kampus.

Konten website dapat dikelola oleh admin sehingga informasi yang ditampilkan selalu dapat diperbarui.

## 2. Pengguna

- **Pengunjung:** Calon mahasiswa, mahasiswa, orang tua, mitra, dan masyarakat umum.
- **Editor:** Mengelola berita dan pengumuman kampus.
- **Admin:** Mengelola seluruh konten website dan pengguna.

## 3. Fitur Publik

- **Beranda:** Menampilkan hero slider, sambutan pimpinan, berita terbaru, pengumuman, program studi, fasilitas, dan testimoni.
- **Profil:** Menampilkan profil kampus, visi, dan misi.
- **Program Studi:** Menampilkan daftar dan informasi program studi.
- **Fasilitas:** Menampilkan fasilitas kampus.
- **Berita:** Menampilkan daftar berita, detail berita, dan fitur pencarian.
- **Footer:** Menampilkan tautan menuju sistem informasi kampus.

## 4. Fitur Admin

Admin dapat login dan mengakses dashboard untuk mengelola:

- Hero slider.
- Sambutan pimpinan.
- Visi dan misi.
- Berita.
- Pengumuman.
- Program studi.
- Fasilitas.
- Testimoni.
- Tautan sistem informasi.
- Pengguna.
- Agenda kegiatan kampus.

## 5. Hak Akses

- **Admin:** Memiliki akses untuk mengelola seluruh modul dan pengguna.
- **Editor:** Hanya memiliki akses untuk mengelola berita dan pengumuman.

## 6. Data

Data yang digunakan dalam aplikasi meliputi:

- users
- posts
- pages
- study_programs
- facilities
- hero_slides
- testimonials
- site_links
- events

## 7. Kebutuhan Non-Fungsional

- Website responsif pada perangkat desktop dan mobile.
- Menggunakan validasi data di sisi server.
- Menggunakan perlindungan CSRF.
- Password disimpan menggunakan hash.
- Menggunakan pagination pada daftar data.
- Setiap berita memiliki slug yang unik.
- Hak akses pengguna dibatasi sesuai role.

## 8. Teknologi

- Laravel 13
- PHP 8.3 atau lebih baru
- Blade
- Tailwind CSS
- Alpine.js
- MySQL untuk database lokal.

Kode aplikasi harus dapat dipindahkan ke PostgreSQL dengan menggunakan Eloquent dan menghindari query khusus MySQL.

## 9. Di Luar Lingkup

- Pendaftaran mahasiswa baru secara online.
- Sistem Informasi Akademik (SIAKAD).
- Pembayaran biaya kuliah secara online.

## 10. Kriteria Selesai

- Konten yang disimpan admin dapat ditampilkan pada halaman publik.
- Editor mendapatkan respons 403 ketika mencoba membuka halaman manajemen pengguna.
- Website tampil dengan baik pada ukuran layar 360 px dan 1366 px.
- Pengunjung dapat melihat informasi profil, program studi, fasilitas, berita, dan pengumuman.
- Admin dapat mengelola seluruh konten melalui dashboard.

## 11. Fitur Khas Institusi

**Agenda Kegiatan Kampus**

Portal menyediakan fitur agenda kegiatan kampus yang menampilkan informasi seminar, workshop, lomba, dan kegiatan mahasiswa.

Kriteria selesai:
- Admin dapat menambahkan, mengubah, dan menghapus agenda.
- Setiap agenda memiliki judul, tanggal, lokasi, dan deskripsi.
- Agenda yang sudah disimpan dapat ditampilkan pada halaman publik.