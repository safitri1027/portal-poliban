# AGENTS.md — Portal POLIBAN

## 1. Identitas Proyek
Proyek ini adalah Portal Institusi Politeknik Negeri Banjarmasin (POLIBAN).

## 2. Teknologi
- Laravel 13
- PHP 8.3+
- Blade
- Tailwind CSS
- Alpine.js
- MySQL 8

## 3. Aturan Pengembangan
- Ikuti kebutuhan dan fitur yang tercantum dalam `docs/PRD.md`.
- Gunakan struktur folder Laravel sesuai standar.
- Gunakan penamaan variabel, fungsi, dan file yang jelas.
- Hindari kode yang berulang.
- Gunakan komponen Blade agar kode lebih mudah digunakan kembali.
- Pastikan tampilan responsif pada desktop dan mobile.

## 4. Aturan Database
- Gunakan migration untuk membuat dan mengubah struktur tabel.
- Gunakan Eloquent ORM untuk mengakses database.
- Terapkan relasi antar tabel sesuai kebutuhan.
- Gunakan validasi sebelum menyimpan data.

## 5. Keamanan
- Terapkan autentikasi untuk halaman admin.
- Terapkan role Admin dan Editor.
- Gunakan middleware untuk membatasi hak akses.
- Simpan password menggunakan hashing.
- Gunakan validasi dan perlindungan CSRF.

## 6. Aturan Antarmuka
- Gunakan desain yang konsisten.
- Pastikan navigasi mudah dipahami.
- Gunakan bahasa Indonesia pada konten website.
- Pastikan tampilan nyaman digunakan pada perangkat mobile.

## 7. Acuan Utama
Sebelum mengembangkan fitur, baca dan ikuti dokumen `docs/PRD.md`.
Jika terdapat perubahan kebutuhan, sesuaikan implementasi dengan PRD terbaru.