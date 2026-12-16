# DESIGN.md — Sistem Desain Portal POLIBAN

> Dokumentasi aset dan sistem desain Portal Institusi Politeknik Negeri Banjarmasin (POLIBAN) hasil ekstraksi dari proyek Google Stitch **“POLIBAN Institutional Web Portal”**.
> Dokumen ini menjadi acuan visual sebelum implementasi ke Laravel/Blade. **Belum ada kode aplikasi Laravel yang dibuat pada tahap ini.**

---

## 1. Sumber & Cakupan

| Item | Keterangan |
| --- | --- |
| Proyek Stitch | `projects/11314199173653056077` — *POLIBAN Institutional Web Portal* |
| Design system instance | `assets/canvas_node_node_16205301997908764608` — *POLIBAN Academic Portal Design System* |
| Jenis layar | 6 layar `DESIGN`, `DESKTOP`, lebar 1280 px |
| Bahasa konten | Indonesia |
| Tanggal sinkronisasi aset | 16 Desember 2026 |
| Status verifikasi HTML | Keenam file HTML di `design/pages/` identik (SHA-256) dengan hasil `download_file` Stitch |
| Status mode gelap | Token gelap tersedia di konfigurasi, tetapi **belum diterapkan** pada 6 layar (semua layar memakai palet terang) |

### Daftar layar Stitch

| No | Layar | Screen ID | Ukuran kanvas | File HTML | Screenshot halaman penuh | Screenshot viewport |
| --- | --- | --- | --- | --- | --- | --- |
| 1 | Beranda — Portal POLIBAN | `node_9989361181231348869` | 1280 × 3806 | `pages/beranda.html` | `screenshots/beranda-full.png` | `screenshots/beranda.png` |
| 2 | Profil & Visi Misi — Portal POLIBAN | `node_10821419498255963898` | 1280 × 1817 | `pages/profil.html` | `screenshots/profil-full.png` | `screenshots/profil.png` |
| 3 | Program Studi — Portal POLIBAN | `node_10464423596619705334` | 1280 × 2183 | `pages/program-studi.html` | `screenshots/program-studi-full.png` | `screenshots/program-studi.png` |
| 4 | Berita Kampus — Portal POLIBAN | `node_3315306665250213931` | 1280 × 2131 | `pages/berita.html` | `screenshots/berita-full.png` | `screenshots/berita.png` |
| 5 | Fasilitas Kampus — Portal POLIBAN | `node_4473056644598860773` | 1280 × 1521 | `pages/fasilitas.html` | `screenshots/fasilitas-full.png` | `screenshots/fasilitas.png` |
| 6 | Agenda Kegiatan — Portal POLIBAN | `node_15191656623041447184` | 1280 × 1518 | `pages/agenda.html` | `screenshots/agenda-full.png` | `screenshots/agenda.png` |

> Screenshot `-full.png` adalah render halaman penuh pada lebar 1440 px; screenshot tanpa akhiran adalah tampilan viewport 1440 × 1200 px. Perbedaan tinggi beberapa piksel dengan kanvas Stitch (1280 px) wajar karena perbedaan lebar render dan pembulatan font.
> API Stitch tidak mengembalikan berkas tangkapan layar (`screenshot: {}`), sehingga screenshot dihasilkan dari render HTML lokal yang sudah terverifikasi identik.

---

## 2. Ringkasan & Prinsip Desain

Sistem desain dirancang untuk portal resmi perguruan tinggi vokasi negeri yang **terpercaya, modern, dan berorientasi industri**. Gaya visual: **Corporate / Modern Academic** — wibawa akademis melalui biru tua maritim, keterbacaan tinggi di atas permukaan putih-biru muda, serta aksen emas institusional yang digunakan secara terukur.

**Target pengguna:** calon mahasiswa, mahasiswa aktif, dosen, mitra industri, dan masyarakat umum.

**Prinsip utama:**

1. **Biru tua sebagai struktur.** `#00163A` dipakai untuk header sticky, banner halaman, hero, footer, tombol utama, dan judul penting.
2. **Permukaan terang berlapis tonal.** Latar `#F8F9FF`, kartu putih murni `#FFFFFF`, dan section selang-seling `#EFF4FF`/`#FFFFFF` membentuk hierarki tanpa bayangan berat.
3. **Emas untuk penekanan terukur.** `#D4A017` hanya untuk badge/lencana, angka statistik, eyebrow di latar gelap, tautan aktif, tombol CTA sekunder, dan aksen judul footer — bukan untuk teks panjang di atas putih.
4. **Grid 12 kolom, ritme 4/8 px.** Konten dibatasi `1280px`, jarak antar-section lega (32 px mobile → 64 px desktop).
5. **Tipografi tegas dua keluarga.** **Alata** untuk display/headline dan **Instrument Sans** untuk seluruh teks antarmuka; **Spline Sans Mono** untuk eyebrow, tanggal, angka statistik (`tabular-nums`).
6. **Mobile-first dan responsif.** Semua grid runtuh ke 1 kolom di mobile; navigasi utama berubah menjadi drawer yang dapat dibuka-tutup.

---

## 3. Warna

Palet diimplementasikan di Tailwind sebagai prefiks `light-*` (mode terang) dan `dark-*` (mode gelap), dengan `darkMode: 'class'`.

### 3.1 Token global (berlaku kedua mode)

| Token | Nilai | Peran |
| --- | --- | --- |
| `accent` | `#D4A017` | Emas institusional; CTA sekunder, badge hero, angka statistik, eyebrow di latar gelap, aksen judul footer |
| `accent-light` | `#FFEFD6` | Latar badge status/kategori (emas lembut) |
| `on-accent` | `#261900` | Teks/ikon di atas `accent` dan `accent-light` |
| `success` | `#15803D` | Badge status keberhasilan/terakreditasi |
| `on-success` | `#FFFFFF` | Teks di atas `success` |

### 3.2 Mode terang (`light-*`)

| Token | Hex | Kelas Tailwind | Penggunaan aktual di layar |
| --- | --- | --- | --- |
| `primary` | `#00163A` | `light-primary` | Header, banner halaman, hero, footer, tombol utama, tab aktif, kartu visi, kotak tanggal agenda, judul `h1–h3` |
| `on-primary` | `#FFFFFF` | `light-on-primary` | Teks/ikon di atas `primary` |
| `primary-container` | `#0B2A5B` | `light-primary-container` | Hover tombol primary, nav aktif/hover, drawer mobile, kartu statistik hero, kartu testimoni, garis batas header/footer |
| `on-primary-container` | `#D8E2FF` | `light-on-primary-container` | Teks sekunder di atas `primary` (deskripsi hero/banner, isi kartu testimoni, tautan footer, copyright) |
| `secondary` | `#7A5900` | `light-secondary` | Teks eyebrow `mono-sm` di latar terang, tanggal berita, ikon aksen (target, centang), kredit/jabatan, penanda jurusan |
| `on-secondary` | `#FFFFFF` | `light-on-secondary` | Teks di atas `secondary` (tidak dipakai langsung di 6 layar) |
| `secondary-container` | `#FFC64B` | `light-secondary-container` | Hover tombol aksen (`hover:bg-light-secondary-container`) |
| `on-secondary-container` | `#402D00` | `light-on-secondary-container` | Teks di atas `secondary-container` (tidak dipakai langsung) |
| `background` / `surface` | `#F8F9FF` | `light-background`, `light-surface` | Latar halaman dan section utama |
| `on-background` / `on-surface` | `#0D1C2E` | `light-on-background`, `light-on-surface` | Teks utama halaman |
| `surface-container-lowest` | `#FFFFFF` | `light-surface-container-lowest` | Latar kartu, section putih bersih (sambutan, profil, misi/tujuan) |
| `surface-container-low` | `#EFF4FF` | `light-surface-container-low` | Section selang-seling (berita+pengumuman di beranda), tile statistik profil, tab nonaktif, tombol tersier di latar gelap |
| `surface-container` | `#E6EEFF` | `light-surface-container` | Badge netral/kategori, hover tab, kotak ikon placeholder |
| `surface-container-high` | `#DCE9FF` | `light-surface-container-high` | Permukaan elevasi lebih tinggi (disiapkan, belum dipakai di 6 layar) |
| `on-surface-variant` | `#44474F` | `light-on-surface-variant` | Teks deskripsi/paragraf sekunder, meta tanggal, tab nonaktif |
| `outline` | `#747780` | `light-outline` | Garis outline netral (disiapkan) |
| `outline-variant` | `#C4C6D0` | `light-outline-variant` | Garis batas kartu, footer kartu, pemisah section, border tombol tersier, border tab list |
| `error` | `#BA1A1A` | `light-error` | Warna kesalahan (disiapkan untuk form/validasi) |
| `on-error` | `#FFFFFF` | `light-on-error` | Teks di atas `error` |

### 3.3 Mode gelap (`dark-*`)

Token berikut tersedia di konfigurasi Tailwind dan manifest design system. Karena `darkMode: 'class'`, penerapannya nanti cukup dengan menambahkan kelas `dark` pada elemen induk. **Belum ada satu pun kelas `dark:*` yang dipakai di 6 halaman saat ini.**

| Token | Hex | Token | Hex |
| --- | --- | --- | --- |
| `primary` | `#AEC6FF` | `surface-container-lowest` | `#010F20` |
| `on-primary` | `#122F60` | `surface-container-low` | `#0D1C2E` |
| `primary-container` | `#0B2A5B` | `surface-container` | `#122032` |
| `on-primary-container` | `#D8E2FF` | `surface-container-high` | `#1D2B3D` |
| `secondary` | `#F6BE43` | `on-surface` | `#D5E3FC` |
| `on-secondary` | `#402D00` | `on-surface-variant` | `#C4C6D0` |
| `secondary-container` | `#BA8803` | `outline` | `#8E909A` |
| `on-secondary-container` | `#2C2A25` | `outline-variant` | `#44474F` |
| `background` / `surface` | `#051425` | `error` | `#FFB4AB` |
| `on-background` | `#D5E3FC` | `on-error` | `#690005` |

### 3.4 Kontras & aturan aksesibilitas warna

Rasio kontras terhitung (WCAG 2.1):

| Pasangan | Rasio | Catatan |
| --- | --- | --- |
| `#FFFFFF` di `#00163A` | 17,86 : 1 | AAA — teks utama di header/banner/footer |
| `#D8E2FF` di `#00163A` | 13,81 : 1 | AAA — teks sekunder di latar biru tua |
| `#0D1C2E` di `#F8F9FF` | 16,35 : 1 | AAA — teks utama halaman |
| `#44474F` di `#F8F9FF` | 8,84 : 1 | AAA — paragraf sekunder |
| `#44474F` di `#FFFFFF` | 9,29 : 1 | AAA — deskripsi di kartu putih |
| `#7A5900` di `#F8F9FF` | 6,14 : 1 | AA — eyebrow/tanggal `mono-sm` |
| `#D4A017` di `#00163A` | 7,52 : 1 | AAA — angka statistik/eyebrow di latar gelap |
| `#261900` di `#D4A017` | 7,24 : 1 | AAA — teks di atas tombol/badge emas |
| `#261900` di `#FFEFD6` | 15,20 : 1 | AAA — teks badge kategori |
| `#15803D` / `#FFFFFF` | 5,02 : 1 | AA — badge sukses |
| `#D4A017` di `#FFFFFF` | **2,38 : 1** | ❌ Jangan untuk teks biasa; hanya untuk elemen dekoratif/ikon besar |
| `#747780` di `#F8F9FF` | 4,26 : 1 | Hanya untuk garis/outline, bukan teks kecil |

**Aturan praktis:**

- Di latar putih/terang, gunakan `text-light-secondary` (`#7A5900`) atau `text-light-primary`, bukan `text-accent`.
- Emas `accent` aman sebagai teks di atas `primary`/`primary-container` dan sebagai latar dengan `on-accent`.
- Jangan menyampaikan status hanya lewat warna; badge selalu disertai teks.

---

## 4. Tipografi

### 4.1 Keluarga font

| Peran | Font | Sumber | Pemakaian |
| --- | --- | --- | --- |
| Display & headline | **Alata** (400) | Google Fonts | `h1` hero/banner, judul section, angka statistik besar, judul kartu visi/agenda |
| Title, body, label | **Instrument Sans** (400, 500, 600, 700) | Google Fonts | Judul kartu, paragraf, navigasi, tombol, label, badge, footer |
| Mono | **Spline Sans Mono** (400, 500) | Google Fonts | Eyebrow section (huruf kapital), tanggal, waktu, nomor/statistik (`tabular-nums`), durasi semester, kontak footer, URL |

```html
<link href="https://fonts.googleapis.com/css2?family=Alata&family=Instrument+Sans:wght@400;500;600;700&family=Spline+Sans+Mono:wght@400;500&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
```

Kelas utilitas font: `font-display`, `font-headline` (Alata), `font-title`, `font-body`, `font-label` (Instrument Sans), `font-mono` (Spline Sans Mono). `body` memakai `font-body antialiased`.

### 4.2 Skala tipografi

| Token | Font | Ukuran / Line-height | Weight | Letter-spacing | Pemakaian |
| --- | --- | --- | --- | --- | --- |
| `display-lg` | Alata | 48 px / 56 px | 400 | -0.5 px | `h1` banner halaman & hero (mulai `md:`) |
| `display-lg-mobile` | Alata | 32 px / 38 px | 400 | -0.25 px | `h1` pada mobile |
| `headline-lg` | Alata | 36 px / 44 px | 400 | -0.25 px | Judul section, judul berita utama, judul visi |
| `headline-lg-mobile` | Alata | 26 px / 32 px | 400 | 0 | Judul section pada mobile (`text-headline-lg-mobile md:text-headline-lg`) |
| `headline-md` | Alata | 24 px / 32 px | 400 | 0 | Angka statistik profil, angka tanggal agenda, judul kartu misi/tujuan, ikon besar |
| `title-lg` | Instrument Sans | 20 px / 28 px | 600 | 0 | Judul kartu prodi, berita, fasilitas, agenda, judul item |
| `title-md` | Instrument Sans | 16 px / 24 px | 600 | 0 | Nama brand header, judul pengumuman, nama pemberi testimoni |
| `body-lg` | Instrument Sans | 16 px / 26 px | 400 | 0 | Deskripsi hero/banner, paragraf pembuka, isi misi |
| `body-md` | Instrument Sans | 14 px / 22 px | 400 | 0 | Deskripsi kartu, isi pengumuman, lokasi agenda, alamat footer |
| `label-lg` | Instrument Sans | 14 px / 20 px | 600 | 0.1 px | Tombol, tautan navigasi, tab, tautan aksi, CTA |
| `label-sm` | Instrument Sans | 12 px / 16 px | 600 | 0.2 px | Badge, label sekunder, copyright, sub-brand |
| `mono-sm` | Spline Sans Mono | 12 px / 16 px | 500 | 0.3 px | Eyebrow, tanggal, waktu, semester, telepon/email, URL |

### 4.3 Aturan penerapan

- Judul panjang memakai `text-balance`; paragraf memakai `text-pretty` dan sering dibatasi `max-w-prose`.
- Eyebrow section ditulis kapital di konten (mis. `KABAR KAMPUS`, `AKADEMIK & JURUSAN`) dengan `font-mono text-mono-sm`; di latar terang berwarna `text-light-secondary`, di latar biru tua berwarna `text-accent`.
- Angka statistik, tanggal, waktu, semester, dan jumlah program studi memakai `tabular-nums`.
- Pasangkan heading dengan kelas responsif: `font-display text-display-lg-mobile md:text-display-lg` atau `font-headline text-headline-lg-mobile md:text-headline-lg`.
- Hierarki heading dijaga semantik: satu `h1` per halaman (di banner/hero), `h2` untuk judul section, `h3`/`h4` untuk judul kartu (beberapa kartu memakai `h2` di halaman daftar karena tidak ada heading lain di section).

---

## 5. Layout, Grid & Spacing

### 5.1 Prinsip layout

- **Fixed-max-width grid**: kontainer `max-w-7xl` = 1280 px, selalu dipusatkan dengan `mx-auto`.
- **Padding horizontal kontainer**: `px-gutter-md` (16 px) di mobile, `md:px-gutter-lg` (24 px) di tablet ke atas.
- **Jarak vertikal section**: `py-gutter-xl` (32 px) di mobile, `md:py-section` (64 px) di desktop.
- **Header** setinggi `h-20` (80 px), `sticky top-0 z-40`.
- **Grid 12 kolom** di desktop (`grid-cols-1 lg:grid-cols-12`) untuk pembagian asimetris seperti 8/4 (beranda) dan 6/5/4 (footer); grid kartu memakai 1/2/3/4 kolom sesuai kepadatan.

### 5.2 Breakpoint yang dipakai

Mengikuti default Tailwind CSS:

| Breakpoint | Lebar minimum | Perilaku utama |
| --- | --- | --- |
| default | 0 px | 1 kolom, padding 16 px, section 32 px |
| `sm:` | 640 px | CTA header "Info PMB 2026" muncul; tile statistik profil 3 kolom; item agenda mulai sejajar |
| `md:` | 768 px | Padding kontainer 24 px; section 64 px; grid kartu 2 kolom; footer 12 kolom; judul memakai ukuran desktop |
| `lg:` | 1024 px | Navigasi utama tampil; drawer mobile disembunyikan; grid kartu 3–4 kolom; split 12 kolom aktif |
| `xl:` / `max-w-7xl` | 1280 px | Batas lebar konten tercapai |

### 5.3 Token spacing

| Token | Nilai | Kelas | Contoh penggunaan |
| --- | --- | --- | --- |
| `gutter-xs` | 4 px | `gap-gutter-xs`, `px-…`, `py-…` | Jarak ikon–teks, jarak vertikal eyebrow–judul |
| `gutter-sm` | 8 px | `gap-gutter-sm` | Jarak antar-badge, jarak item dalam kartu, jarak logo–brand |
| `gutter-md` | 16 px | `gap-gutter-md`, `p-gutter-md`, `px-gutter-md` | Jarak antar-tombol, padding kartu pengumuman, padding tile statistik profil |
| `gutter-lg` | 24 px | `gap-gutter-lg`, `p-gutter-lg`, `px-gutter-lg` | Padding kartu, gap grid kartu, padding area konten artikel |
| `gutter-xl` | 32 px | `gap-gutter-xl`, `py-gutter-xl`, `p-gutter-xl` | Gap antar-kolom utama, padding vertikal section mobile, padding kartu visi/artikel unggulan |
| `section` | 64 px | `py-section` | Padding vertikal section desktop (`md:py-section`) |
| `page-margin` | 24 px | `page-margin` | Tersedia sebagai token margin halaman; kontainer memakai `md:px-gutter-lg` (24 px) |

### 5.4 Ritme halaman

1. **Header sticky** (80 px, biru tua).
2. **Banner halaman** (biru tua, padding vertikal 32 px) atau **Hero beranda** (gambar + overlay 80%).
3. **Section konten** bergantian permukaan:
   - `bg-light-surface` (utama, `#F8F9FF`)
   - `bg-light-surface-container-lowest` (putih, untuk penekanan)
   - `bg-light-surface-container-low` (biru sangat muda, untuk blok berita/pengumuman)
4. **Footer** biru tua dengan baris copyright di bagian paling bawah.

Pemisah antar-section memakai `border-y border-light-outline-variant` atau `border-b`, bukan bayangan tebal.

---

## 6. Bentuk, Elevasi & Kedalaman

### 6.1 Radius

| Token | Nilai | Kelas | Penggunaan |
| --- | --- | --- | --- |
| `sm` | 4 px | `rounded-sm` | Tersedia; jarang dipakai |
| `DEFAULT` | 8 px | `rounded` | Tombol, tautan navigasi, tab, tile statistik profil, item pengumuman |
| `md` | 12 px | `rounded-md` | Kartu konten (prodi, berita, fasilitas, agenda, pengumuman), kartu statistik hero, kartu testimoni, kartu misi, kotak tanggal agenda |
| `lg` | 16 px | `rounded-lg` | Kartu artikel unggulan, kartu visi, bingkai foto (direktur, kampus), kartu fasilitas (`card-elevated` di manifest) |
| `xl` | 24 px | `rounded-xl` | Tersedia; belum dipakai di 6 layar |
| `full` | 9999 px | `rounded-full` | Badge, lencana kategori, label gelar (D3/D4) |

> Catatan konsistensi: di layar aktual, mayoritas kartu memakai `rounded-md` (12 px) dan artikel unggulan/visi/bingkai foto memakai `rounded-lg` (16 px). Tombol dan tab memakai `rounded` (8 px).

### 6.2 Border

- **Kartu & elemen terang:** `border border-light-outline-variant` (`#C4C6D0`).
- **Pemisah dalam kartu (footer kartu, header kartu misi):** `border-t`/`border-b border-light-outline-variant`.
- **Header & footer utama:** `border-light-primary-container` (`#0B2A5B`).
- **Kartu di atas latar gelap (hero stats, testimoni):** `border border-light-on-primary-container/20`.
- **Tombol tersier:** `border border-light-outline-variant` dengan latar `bg-light-surface-container-lowest`.
- **Ikon/aksesori dekoratif:** tidak memakai border, cukup blok warna tonal.

### 6.3 Bayangan (elevasi)

Elevasi dibangun terutama lewat **lapisan tonal** (`surface` → `surface-container-low` → `surface-container-lowest`) dan garis batas halus. Bayangan hanya berupa `shadow-sm` (bayangan sangat lembut Tailwind) pada:

- Header sticky
- Kartu konten (kartu berita, prodi, artikel unggulan, fasilitas, agenda)
- Kartu `card-action` dan `card-interactive`

Tidak ada `shadow-md`/`shadow-lg` di layar mana pun. Saat hover, kartu interaktif mengubah warna border menjadi `hover:border-light-primary` dan judul di dalamnya menjadi `group-hover:text-light-secondary` — bukan menambah bayangan atau mengangkat posisi.

---

## 7. Motion & Micro-interaction

Token di `tailwind.config`:

| Token | Durasi | Delay | Kurva | Kelas | Penggunaan |
| --- | --- | --- | --- | --- | --- |
| `state-change` | 150 ms | 0 ms | `ease-out` | `duration-state-change ease-state-change` | Perubahan warna latar/teks/border pada tombol, tautan nav, tab, kartu hover, judul kartu hover |
| `surface-enter` | 240 ms | 0 ms | `cubic-bezier(0.2, 0, 0, 1)` | `duration-surface-enter` | Disiapkan untuk kemunculan permukaan/panel (drawer, dropdown); belum banyak dipakai di 6 layar |

**Pola interaksi yang ada di HTML:**

- Tombol & tautan: `transition-colors duration-state-change ease-state-change`.
- Kartu tautan beranda: `group` pada kartu, `group-hover:text-light-secondary transition-colors duration-state-change` pada judul, `hover:border-light-primary` pada kartu.
- Fokus keyboard: `focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary` (atau `outline-accent` pada tombol aksen).
- Tombol nonaktif: `disabled:opacity-50 disabled:cursor-not-allowed`.
- Drawer mobile: ditampilkan/disembunyikan dengan mengubah kelas `hidden` via JavaScript, disertai `aria-expanded` pada tombol pemicu.
- Filter tab: mengganti `aria-selected` dan warna tab aktif/nonaktif via JavaScript.

**Rekomendasi implementasi:** hormati `prefers-reduced-motion: reduce` dengan mematikan transisi non-esensial, dan pertahankan durasi ≤ 240 ms.

---

## 8. Ikonografi

- **Library:** Material Symbols Outlined (font variable, sumbu `wght` 100–700 dan `FILL` 0–1).
- **Ukuran ikon mengikuti skala teks:**
  - Ikon inline di tombol/tautan: `text-title-md` (16 px).
  - Ikon tombol ikon (hamburger): `text-title-lg` (20 px).
  - Ikon dekoratif di label/daftar: `text-label-lg`/`text-title-lg`.
  - Ikon besar di kartu visi, misi, fasilitas: `text-headline-md`/`text-headline-lg`.
- Semua ikon dekoratif memakai `aria-hidden="true"`.
- Ikon yang tampil di 6 layar: `menu`, `verified`, `school`, `arrow_forward`, `visibility`, `flag`, `track_changes`, `check_circle`, `menu_book`, `precision_manufacturing`, `memory`, `architecture`, `stadium`, `monitoring`, `event_available`, `build`, `emoji_events`, `groups`.
- Tombol ikon selalu memiliki `aria-label` (mis. `aria-label="Buka menu navigasi"`).

---

## 9. Komponen

Komponen kanonik dari manifest Stitch: **Badge**, **Button**, **Card**, **Tabs**, **Typography**. Berikut spesifikasi yang digabung dengan pemakaian aktual di enam layar.

### 9.1 Header / Navbar (`<header>`)

**Anatomi:**

```
<header sticky top-0 z-40 bg-light-primary text-light-on-primary border-b border-light-primary-container shadow-sm>
  ├─ kontainer: max-w-7xl mx-auto px-gutter-md md:px-gutter-lg h-20 flex items-center justify-between gap-gutter-md
  │  ├─ Brand: logo 44×44 (w-11 h-11 object-contain) + dua baris teks
  │  │    • title-md on-primary tracking-tight: "POLIBAN"
  │  │    • label-sm on-primary-container: "Politeknik Negeri Banjarmasin"
  │  ├─ Nav desktop (hidden lg:flex items-center gap-gutter-xs)
  │  │    • item: px-3 py-2 rounded font-label text-label-lg
  │  │    • aktif: bg-light-primary-container text-accent + aria-current="page"
  │  │    • nonaktif: text-light-on-primary hover:bg-light-primary-container
  │  └─ Aksi kanan (flex items-center gap-gutter-sm)
  │       • CTA sekunder "Info PMB 2026": hidden sm:inline-flex, px-gutter-md py-2.5 rounded bg-accent text-on-accent hover:bg-light-secondary-container
  │       • Tombol menu mobile: lg:hidden w-10 h-10 rounded bg-light-primary-container text-light-on-primary hover:bg-accent hover:text-on-accent, aria-expanded, aria-controls="mobile-nav"
  └─ Drawer mobile (hidden lg:hidden bg-light-primary-container border-t border-light-primary px-gutter-md py-gutter-md)
       • daftar vertikal gap-gutter-xs; item px-3 py-2.5 rounded label-lg
       • aktif: bg-light-primary text-accent; nonaktif: text-light-on-primary hover:bg-light-primary
```

- Urutan tautan: **Beranda, Profil, Program Studi, Berita, Fasilitas, Agenda**.
- `header` yang sama diulang di keenam halaman; tautan prototipe mengarah ke path relatif (`../beranda/Beranda.html`, dst.).
- Lebar logo 44 px; tinggi header 80 px; jarak antar-item nav 4 px.

### 9.2 Page Banner (5 halaman selain Beranda)

```html
<section class="bg-light-primary text-light-on-primary py-gutter-xl border-b border-light-primary-container">
  <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-sm">
    <span class="font-mono text-mono-sm text-accent">EYEBROW KAPITAL</span>
    <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-primary">Judul Halaman</h1>
    <p class="font-body text-body-lg text-light-on-primary-container max-w-prose">Deskripsi singkat halaman.</p>
  </div>
</section>
```

| Halaman | Eyebrow | Judul `h1` |
| --- | --- | --- |
| Profil | `TENTANG INSTITUSI` | Profil Politeknik Negeri Banjarmasin |
| Program Studi | `AKADEMIK POLIBAN` | Daftar Program Studi |
| Berita | `WARTA POLIBAN` | Berita & Publikasi Kampus |
| Fasilitas | `INFRASTRUKTUR VOKASI` | Fasilitas Kampus POLIBAN |
| Agenda | `KALENDER KEGIATAN` | Agenda Kegiatan Kampus |

### 9.3 Hero Beranda

- Latar: gambar kampus penuh (`absolute inset-0`, `object-cover`) + overlay `bg-light-primary/80`.
- Konten: `relative max-w-7xl mx-auto px-gutter-md md:px-gutter-lg py-gutter-xl md:py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center`.
- Kolom kiri (`lg:col-span-8`, `flex flex-col gap-gutter-lg`):
  - Badge emas dengan ikon `verified`: `px-3 py-1 rounded-full bg-accent text-on-accent`, isi `label-sm`.
  - `h1` token `display-lg` (mobile `display-lg-mobile`) `text-balance`.
  - Paragraf `body-lg text-light-on-primary-container max-w-prose`.
  - Dua tombol: **sekunder (emas)** "Jelajahi Program Studi" dengan ikon `school`; **tersier gelap** "Profil Institusi" (`border-light-on-primary-container bg-light-primary-container text-light-on-primary hover:bg-light-primary`).
- Kolom kanan (`lg:col-span-4`, `grid grid-cols-2 gap-gutter-md`): empat tile statistik
  - `p-gutter-lg rounded-md bg-light-primary-container border border-light-on-primary-container/20 flex flex-col gap-gutter-xs`
  - Angka: `font-headline text-headline-lg-mobile md:text-headline-lg text-accent tabular-nums` — nilai `5`, `19`, `5.400+`, `120+`.
  - Label: `font-label text-label-lg text-light-on-primary`.

### 9.4 Section Header (judul section + tautan kanan)

```html
<div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs">
    <span class="font-mono text-mono-sm text-light-secondary">EYEBROW</span>
    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">Judul Section</h2>
  </div>
  <!-- tautan/aksi kanan (opsional) -->
</div>
```

- Di section gelap (testimoni): eyebrow `text-accent`, judul `text-light-on-primary`.
- Tautan kanan: tautan teks + `arrow_forward` atau tombol tersier ringkas (`px-gutter-md py-2.5`).

### 9.5 Button & Tautan Aksi

**Kelas dasar:** `inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2`.

| Varian | Latar & teks | Hover | Border | Catatan |
| --- | --- | --- | --- | --- |
| Primary | `bg-light-primary text-light-on-primary` | `hover:bg-light-primary-container` | — | Aksi utama; fokus `outline-light-primary` |
| Secondary (aksen) | `bg-accent text-on-accent` | `hover:bg-light-secondary-container` | — | CTA emas; fokus `outline-accent` |
| Tertiary | `bg-light-surface-container-lowest text-light-primary` | `hover:bg-light-surface-container-low` | `border border-light-outline-variant` | Aksi sekunder di latar terang; fokus `outline-light-primary` |
| Tertiary di latar gelap | `bg-light-primary-container text-light-on-primary` | `hover:bg-light-primary` | `border border-light-on-primary-container` | Dipakai di hero beranda |
| Primary disabled | `bg-light-primary text-light-on-primary opacity-50 cursor-not-allowed` | — | — | Atribut `disabled` |
| Icon button | `w-10 h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary` | `hover:bg-light-surface-container-low` | `border-light-outline-variant` | Ikon `text-title-lg`; wajib `aria-label` |
| With icon | Kelas primary + ikon di kiri (`material-symbols-outlined text-title-md`) | — | — | Contoh: `school` + "Jelajahi Program Studi" |

**Ukuran ringkas:** `px-gutter-md py-2.5` dipakai pada CTA header "Info PMB 2026", tombol "Lihat Semua 19 Prodi", CTA agenda, dan tombol tersier di header section.

**Tautan teks dengan panah:**

```html
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
  Semua Berita
  <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
</a>
```

### 9.6 Badge & Pill

Bentuk dasar: `inline-flex items-center rounded-full font-label text-label-sm`. Padding bervariasi: `px-3 py-1` (badge hero/berita utama/manifest), `px-2.5 py-1` (badge gelar prodi), `px-2.5 py-0.5` (badge kategori di kartu berita/pengumuman/agenda).

| Varian | Kelas | Contoh isi |
| --- | --- | --- |
| Status emas | `bg-accent-light text-on-accent` | `Sarjana Terapan (D4)`, `Akademik`, `Workshop`, `RPL`, `Kegiatan Mahasiswa` |
| Status emas solid + ikon | `bg-accent text-on-accent` + ikon `verified text-label-lg` | `Penerimaan Mahasiswa Baru TA 2026/2027` |
| Akademik/netral | `bg-light-surface-container text-light-primary` | `Diploma III (D3)`, `Prestasi`, `Kemahasiswaan`, `Kerja Sama`, `Seminar`, `Lomba`, `PMB`, `Kepegawaian` |
| Sukses | `bg-success text-on-success` | `Terakreditasi Unggul` |
| Numerik | `inline-flex items-center justify-center min-w-6 h-6 px-2 rounded-full bg-light-primary text-light-on-primary tabular-nums` + `label-sm` | `19` |
| Dot/penanda | Varian manifest tersedia | — |

### 9.7 Card

**Gaya dasar kartu terang:**

```html
bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm
```

**Struktur umum:** gambar di atas (`w-full h-44/h-48/h-52 object-cover`) → badan `p-gutter-lg flex flex-col gap-gutter-sm` → footer opsional `px-gutter-lg py-gutter-md border-t border-light-outline-variant flex items-center justify-between`.

#### a. `card-action` — Kartu Jurusan (Beranda)

- Grid: `grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch`.
- Struktur: `<article>` dengan `h-full flex flex-col justify-between`; gambar `h-44`; badge jumlah prodi (`label-sm text-light-secondary`); judul `title-lg`; deskripsi `body-md text-light-on-surface-variant`; footer berisi jenjang (`mono-sm text-light-on-surface-variant`, mis. `D3 & D4`) dan tautan `Detail →` dengan `arrow_forward`.
- Isi: 4 jurusan — Teknik Sipil & Kebumian, Teknik Mesin & Alat Berat, Teknik Elektro & Informatika, Akuntansi & Bisnis Digital.

#### b. `card-interactive` — Kartu Berita Beranda

- Berupa `<a>` dengan `group h-full flex flex-col rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden hover:border-light-primary transition-colors duration-state-change`.
- Gambar `h-48`; isi: tanggal `mono-sm text-light-secondary tabular-nums` (format `09 DESEMBER 2026`), judul `title-lg` dengan `group-hover:text-light-secondary`, ringkasan `body-md`.
- Grid 2 kolom di dalam area 8 kolom.

#### c. `card-elevated` — Kartu Fasilitas

- Grid: `grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch`.
- Gambar `h-52`; badge/eyebrow `mono-sm text-light-secondary` (mis. `LITERASI & RISET`) di kiri dan ikon `text-title-lg text-light-primary` di kanan; judul `title-lg`; deskripsi `body-md`.
- Dipakai di halaman Fasilitas (6 kartu) dan disederhanakan di beranda (3 kartu, gambar `h-48`, tanpa eyebrow/ikon).

#### d. Kartu Program Studi (halaman Program Studi)

- Grid: `grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch`, 9 kartu contoh.
- Gambar `h-48`; baris badge gelar (`Sarjana Terapan (D4)` = `bg-accent-light text-on-accent`; `Diploma III (D3)` = `bg-light-surface-container text-light-primary`) dan catatan akreditasi/keunggulan (`mono-sm text-light-on-surface-variant`, mis. `Akreditasi Baik Sekali`, `Unggulan Daerah`, `Mitra Industri`).
- Judul `title-lg`; deskripsi `body-md`.
- Footer: nama jurusan (`label-sm text-light-secondary`) dan durasi (`mono-sm text-light-primary`, mis. `8 Semester`).
- Atribut filter: `data-dept="sipil|mesin|elektro|bisnis"` dan kelas `prodi-card`.

#### e. Kartu Berita Daftar (halaman Berita)

- Grid 3 kolom, 6 kartu.
- Gambar `h-48`; baris badge kategori (`px-2.5 py-0.5 rounded-full label-sm`; bergantian `bg-accent-light text-on-accent` dan `bg-light-surface-container text-light-primary`) + tanggal `mono-sm tabular-nums` (`09 Des 2026`).
- Judul `title-lg`; ringkasan `body-md`.
- Footer: rubrik (`label-sm text-light-secondary`) + teks aksi `label-lg text-light-primary` "Baca Berita →".

#### f. Artikel Unggulan (Berita)

- `<article class="grid grid-cols-1 lg:grid-cols-12 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden shadow-sm">`.
- Kiri `lg:col-span-6`: gambar `w-full h-72 lg:h-full object-cover`.
- Kanan `lg:col-span-6 p-gutter-xl flex flex-col justify-between gap-gutter-lg`:
  - Badge `Berita Utama` (`bg-accent-light text-on-accent px-3 py-1 rounded-full label-sm`) + tanggal `mono-sm`.
  - Judul `headline-lg` (`text-headline-lg-mobile md:text-headline-lg`) `text-balance`.
  - Ringkasan `body-lg`.
  - Footer `pt-gutter-md border-t border-light-outline-variant`: penulis `label-sm text-light-secondary` + tautan "Baca Selengkapnya →".

#### g. Kartu Pengumuman (Beranda)

- `<a class="p-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change flex flex-col gap-gutter-xs">`.
- Baris atas: badge kategori (`px-2.5 py-0.5 rounded-full label-sm`) + tanggal `mono-sm text-light-on-surface-variant tabular-nums`.
- Judul `title-md text-light-primary`.
- Ditumpuk dalam 1 kolom (area 4 kolom di samping berita).

#### h. Kartu Testimoni (Beranda, latar gelap)

- `<blockquote class="h-full p-gutter-lg rounded-md bg-light-primary-container border border-light-on-primary-container/20 flex flex-col justify-between gap-gutter-lg">`.
- Kutipan `body-md text-light-on-primary-container text-pretty`.
- Nama `title-md text-light-on-primary`; jabatan `label-sm text-accent`.
- Grid 3 kolom.

#### i. Kartu Visi, Misi & Tujuan (Profil)

- **Kartu Visi:** `p-gutter-xl rounded-lg bg-light-primary text-light-on-primary flex flex-col gap-gutter-md`; baris ikon `visibility` + eyebrow `VISI POLIBAN` (`mono-sm text-accent`); kutipan `headline-lg text-light-on-primary text-balance`.
- **Kartu Misi / Tujuan:** grid 2 kolom (`grid-cols-1 lg:grid-cols-2 gap-gutter-xl`); kartu `p-gutter-xl rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-lg`; header `flex items-center gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant` dengan ikon `flag`/`track_changes` (`text-headline-md text-light-secondary`) dan judul `headline-md`.
- Isi Misi: `<ol>` bernomor `list-decimal pl-5`, teks `body-lg text-light-on-surface-variant`, jarak `gap-gutter-md`.
- Isi Tujuan: `<ul>` dengan ikon `check_circle text-title-lg text-light-secondary` dan teks `body-lg`.

#### j. Tile Statistik Profil

- Grid `grid-cols-1 sm:grid-cols-3 gap-gutter-md`.
- Kartu: `p-gutter-md rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-xs`.
- Nilai `headline-md text-light-primary tabular-nums` (mis. `1987`); label `label-sm text-light-on-surface-variant`.

#### k. Item Agenda (halaman Agenda)

- `<article class="agenda-item p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-gutter-lg shadow-sm">`.
- Kiri: `flex flex-col sm:flex-row sm:items-center gap-gutter-lg`.
  - Kotak tanggal `w-20 h-20 rounded-md bg-light-primary text-light-on-primary flex flex-col items-center justify-center shrink-0`: angka hari `headline-md text-accent tabular-nums`, bulan/tahun `mono-sm text-light-on-primary`.
  - Konten: baris badge kategori + waktu `mono-sm tabular-nums` (`09.00 – 12.30 WITA`); judul `title-lg`; lokasi/pembicara `body-md text-light-on-surface-variant`.
- Kanan: CTA ringkas `px-gutter-md py-2.5 rounded label-lg` dengan ikon — varian emas (`bg-accent text-on-accent`) atau outline lembut (`border border-light-outline-variant bg-light-surface-container-low text-light-primary`), `self-start md:self-center`.
- Atribut filter: `data-cat="seminar|workshop|lomba|mahasiswa"` dan kelas `agenda-item`.

### 9.8 Tabs / Filter

Dipakai di **Program Studi** (filter jurusan) dan **Agenda** (filter kategori).

```html
<div role="tablist" aria-label="Filter Jurusan" class="flex flex-wrap items-center gap-gutter-sm border-b border-light-outline-variant pb-gutter-md">
  <button type="button" role="tab" aria-selected="true"
    class="px-gutter-md py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change">
    Semua Jurusan
  </button>
  <button type="button" role="tab" aria-selected="false"
    class="px-gutter-md py-gutter-sm rounded bg-light-surface-container-low text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-primary font-label text-label-lg transition-colors duration-state-change">
    Teknik Sipil &amp; Kebumian
  </button>
</div>
```

- Tab aktif: biru tua solid, teks putih. Tab nonaktif: biru muda sangat lembut, teks `on-surface-variant`; hover menaikkan ke `surface-container` dan `primary`.
- Daftar tab halaman Program Studi: Semua Jurusan, Teknik Sipil & Kebumian, Teknik Mesin, Teknik Elektro, Akuntansi & Administrasi Bisnis.
- Daftar tab halaman Agenda: Semua Agenda, Seminar, Workshop, Lomba, Kegiatan Mahasiswa.
- Perilaku JS: klik tab mengubah `aria-selected`, mengganti kelas aktif, lalu menampilkan/menyembunyikan item berdasarkan `data-dept`/`data-cat` (`hidden`).

### 9.9 Footer

```html
<footer class="bg-light-primary text-light-on-primary border-t border-light-primary-container">
  <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
    <!-- Kolom 1 (md:col-span-5): brand, alamat, kontak -->
    <!-- Kolom 2 (md:col-span-3): Navigasi Portal -->
    <!-- Kolom 3 (md:col-span-4): Layanan & Tautan Penting -->
  </div>
  <div class="border-t border-light-primary-container bg-light-primary-container/50">
    <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
      <span class="font-label text-label-sm text-light-on-primary-container">© 2026 Politeknik Negeri Banjarmasin. Hak Cipta Dilindungi.</span>
      <span class="font-mono text-mono-sm text-accent">www.poliban.ac.id</span>
    </div>
  </div>
</footer>
```

- **Kolom brand:** logo 44 px + nama institusi (`title-md`) + tagline `Vokasi Unggul & Berdaya Saing` (`label-sm text-accent`); alamat `body-md text-light-on-primary-container`; kontak `mono-sm`: telepon/email dan jam layanan (`Senin–Jumat: 07.30 – 16.00 WITA`).
- **Judul kolom footer:** `title-md text-accent`.
- **Tautan footer:** `font-body text-body-md text-light-on-primary-container hover:text-light-on-primary`.
- Isi kolom **Navigasi Portal**: Beranda, Profil & Visi Misi, Program Studi, Berita Kampus, Fasilitas, Agenda Kegiatan.
- Isi kolom **Layanan & Tautan Penting**: SIAKAD, PMB, UPA Perpustakaan & Repositori, P3M, PPID & Layanan Informasi Publik.
- Footer konsisten di keenam halaman.

### 9.10 Ringkasan token komponen di Tailwind

Semua token di atas didefinisikan di blok `<script id="tailwind-config">` pada setiap file HTML (sumber asli: `tailwind.config.js` Stitch) dan tersedia sebagai:

- Warna: `light-*`, `dark-*`, `accent`, `accent-light`, `on-accent`, `success`, `on-success`
- Radius: `rounded-sm`, `rounded`, `rounded-md`, `rounded-lg`, `rounded-xl`, `rounded-full`
- Spacing: `gutter-xs`, `gutter-sm`, `gutter-md`, `gutter-lg`, `gutter-xl`, `section`, `page-margin`
- Font family: `font-display`, `font-headline`, `font-title`, `font-body`, `font-label`, `font-mono`
- Font size: `text-display-lg`, `text-display-lg-mobile`, `text-headline-lg`, `text-headline-lg-mobile`, `text-headline-md`, `text-title-lg`, `text-title-md`, `text-body-lg`, `text-body-md`, `text-label-lg`, `text-label-sm`, `text-mono-sm`
- Motion: `duration-state-change`, `duration-surface-enter`, `delay-state-change`, `delay-surface-enter`, `ease-state-change`, `ease-surface-enter`

---

## 10. Pola per Halaman

### 10.1 Beranda — `pages/beranda.html`

1. Header sticky (nav 6 item, CTA emas "Info PMB 2026").
2. Hero dengan foto kampus + overlay, badge PMB, `h1`, deskripsi, 2 CTA, dan 4 tile statistik (5 jurusan, 19 prodi, 5.400+ mahasiswa, 120+ mitra).
3. **Sambutan Pimpinan Kampus**: split 4/8 — foto direktur (`rounded-lg border`) dan teks sambutan + atribusi + tautan "Baca Profil & Visi Misi".
4. **Informasi Program Studi**: header section + tombol tersier "Lihat Semua 19 Prodi"; grid 4 kartu `card-action`.
5. **Berita Terbaru & Pengumuman**: section `bg-light-surface-container-low`; split 8/4 — kiri header + 2 `card-interactive`; kanan header + 4 kartu pengumuman bertumpuk.
6. **Fasilitas Kampus Modern**: header section + tautan "Jelajahi Semua Fasilitas"; grid 3 kartu bergambar.
7. **Testimoni**: section biru tua; 3 `blockquote` kartu dengan nama dan peran.
8. Footer bersama.

### 10.2 Profil & Visi Misi — `pages/profil.html`

1. Header + page banner `TENTANG INSTITUSI`.
2. **Sejarah & Identitas Kampus Vokasi**: section putih; split 7/5 — kiri `h2`, dua paragraf, dan 3 tile statistik ringkas (1987, Baik Sekali, 5 Jurusan); kanan foto kampus `rounded-lg h-80`.
3. **Visi & Misi**: section `bg-light-surface` — kartu visi biru tua penuh, lalu grid 2 kolom kartu Misi Institusi (daftar bernomor) dan Tujuan Strategis (daftar centang).
4. Footer.

### 10.3 Program Studi — `pages/program-studi.html`

1. Header + page banner `AKADEMIK POLIBAN`.
2. Section konten: tab filter jurusan (5 tab) di atas garis pemisah, lalu grid 3 kolom berisi 9 kartu prodi dengan badge gelar, catatan akreditasi, deskripsi, footer jurusan + durasi semester.
3. Footer.

### 10.4 Berita Kampus — `pages/berita.html`

1. Header + page banner `WARTA POLIBAN`.
2. Section konten: artikel unggulan split 6/6 (`Berita Utama`), lalu grid 3 kolom berisi 6 kartu berita (kategori, tanggal, judul, ringkasan, rubrik, "Baca Berita →").
3. Footer.

### 10.5 Fasilitas Kampus — `pages/fasilitas.html`

1. Header + page banner `INFRASTRUKTUR VOKASI`.
2. Section konten: grid 3 kolom berisi 6 kartu `card-elevated` — Perpustakaan & E-Library, Bengkel Manufaktur & Alat Berat, Lab Otomasi/Energi/Informatika, Lab Uji Material & Geomatika, Auditorium & Gedung Serbaguna, Galeri Investasi & Mini Bank Syariah. Masing-masing dengan gambar `h-52`, eyebrow mono, ikon, judul, deskripsi.
3. Footer.

### 10.6 Agenda Kegiatan — `pages/agenda.html`

1. Header + page banner `KALENDER KEGIATAN`.
2. Section konten: tab filter kategori (5 tab), lalu daftar vertikal 5 item agenda (`article` horizontal): kotak tanggal biru tua 80×80, badge kategori + waktu, judul, lokasi/keterangan, dan CTA di kanan (emas untuk pendaftaran, outline untuk panduan/info).
3. Footer.

---

## 11. Voice & Content Strategy

- **Nada suara:** formal, informatif, hangat, berorientasi layanan publik dan prestasi vokasi. Bahasa Indonesia baku yang komunikatif (EYD).
- **Kapitalisasi:** *Title Case* untuk nama jurusan, program studi, menu navigasi, dan nama fasilitas; *Sentence Case* untuk judul berita, pengumuman, dan deskripsi.
- **Label aksi:** gunakan kata kerja spesifik — `Jelajahi Program Studi`, `Lihat Semua 19 Prodi`, `Baca Selengkapnya`, `Baca Berita →`, `Daftar Seminar`, `Daftarkan Tim`, `Info Kegiatan`, `Info PMB 2026`. Hindari label generik seperti "Klik Di Sini" atau "OK".
- **Format tanggal & angka:** tanggal Indonesia (`09 Desember 2026` untuk artikel unggulan; singkat `09 Des 2026` di kartu/meta), angka statistik dengan `tabular-nums`.
- **Istilah baku yang dipakai:** POLIBAN, Program Studi, Jurusan, Sarjana Terapan (D4), Diploma III (D3), PMB, SIAKAD, P3M, PPID, WITA.

---

## 12. Aksesibilitas

- **Landmark semantik:** `<header>`, `<nav aria-label="Navigasi Utama">`, `<main>`, `<footer>`, `<section>`, `<article>`, `<blockquote>`.
- **Navigasi mobile:** tombol memiliki `aria-label`, `aria-expanded`, `aria-controls="mobile-nav"`; drawer memakai `<nav aria-label="Navigasi Mobile">`.
- **Status aktif:** tautan nav aktif memakai `aria-current="page"`.
- **Badge status:** memakai `role="status"` pada varian badge kanonik.
- **Tab filter:** `role="tablist"`, `role="tab"`, dan `aria-selected` diperbarui lewat JavaScript.
- **Fokus keyboard:** semua tombol/tautan interaktif memakai `focus-visible:outline-*` 2 px dengan offset 2 px; jangan hilangkan outline tanpa pengganti.
- **Ikon dekoratif:** `aria-hidden="true"`; tombol ikon selalu punya `aria-label`.
- **Gambar:** setiap `<img>` memiliki `alt` deskriptif berbahasa Indonesia.
- **Target sentuh:** tombol ikon 40×40 px (`w-10 h-10`); item navigasi memiliki padding `px-3 py-2` hingga `py-2.5`; tombol CTA minimal tinggi ±40 px.
- **Kontras:** lihat §3.4; jangan memakai `accent` sebagai teks di latar putih.
- **Catatan peningkatan saat implementasi:** tambahkan `aria-live` untuk pengumuman hasil filter, pastikan drawer mobile dapat ditutup dengan Escape dan mengembalikan fokus ke tombol menu, serta sediakan tautan "Lewati ke konten utama" (skip link).

---

## 13. Aset & Struktur Folder

```text
design/
├── DESIGN.md                      # dokumen ini
├── pages/
│   ├── beranda.html               # 11,2 MB (termasuk gambar base64)
│   ├── profil.html                # 223 KB
│   ├── program-studi.html         # 10,7 MB
│   ├── berita.html                # 8,6 MB
│   ├── fasilitas.html             # 7,3 MB
│   └── agenda.html                # 151 KB
└── screenshots/
    ├── beranda.png                # viewport 1440×1200
    ├── beranda-full.png           # halaman penuh 1440×3812
    ├── profil.png
    ├── profil-full.png            # 1440×1820
    ├── program-studi.png
    ├── program-studi-full.png     # 1440×2188
    ├── berita.png
    ├── berita-full.png            # 1440×2135
    ├── fasilitas.png
    ├── fasilitas-full.png         # 1440×1524
    ├── agenda.png
    └── agenda-full.png            # 1440×1523
```

### 13.1 Isi file HTML

Setiap file HTML adalah **halaman mandiri** yang siap dibuka di browser (memerlukan koneksi internet untuk Tailwind Play CDN, Google Fonts, dan Material Symbols):

- `<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries">` — utilitas Tailwind + konfigurasi tema inline (`<script id="tailwind-config">`).
- `<link>` Google Fonts: Alata, Instrument Sans, Spline Sans Mono; Material Symbols Outlined.
- Gambar tertanam sebagai data URI base64; atribut `data-stitch-original-src` menyimpan nama aset asli dari Stitch dalam format `<hash>===../../images/<nama>`.
- Atribut `data-component-id`, `data-component-type`, `data-component-variant`, dan `data-design-text-token` menandai pemakaian komponen dan token tipografi.
- Skrip inline kecil menangani drawer mobile dan filter tab (Program Studi, Agenda).
- Tautan antar-halaman pada prototipe masih memakai path relatif prototipe Stitch (`../beranda/Beranda.html`, dst.) dan perlu dipetakan ke route Laravel saat implementasi.

### 13.2 Aset gambar asli yang tertanam

Tidak ada folder gambar terpisah; seluruh gambar berikut tersimpan sebagai data URI di dalam HTML:

| Aset asli | Dipakai di |
| --- | --- |
| `images/logo_poliban.png` | Semua halaman (header & footer) |
| `images/hero_kampus_poliban.jpg` | Beranda (hero), Profil |
| `images/direktur_poliban.jpg` | Beranda (sambutan) |
| `images/prodi_sipil.jpg` | Beranda, Program Studi, Berita, Fasilitas |
| `images/prodi_mesin.jpg` | Beranda, Program Studi, Berita, Fasilitas |
| `images/prodi_elektro.jpg` | Beranda, Program Studi, Berita, Fasilitas |
| `images/prodi_akuntansi.jpg` | Beranda, Program Studi, Fasilitas |
| `images/berita_expo.jpg` | Beranda, Berita (artikel unggulan) |
| `images/berita_prestasi.jpg` | Beranda, Berita |
| `images/fasilitas_perpustakaan.jpg` | Beranda, Berita, Fasilitas |
| `images/fasilitas_auditorium.jpg` | Beranda, Berita, Fasilitas |

Selain itu, `tailwind.config.js` asli Stitch ditandai pada atribut `data-stitch-original-src` di blok konfigurasi Tailwind setiap halaman.

### 13.3 Ketergantungan eksternal

- Tailwind CSS Play CDN — **hanya untuk prototipe**; pada implementasi produksi kompilasi utilitas ke CSS statis.
- Google Fonts (Alata, Instrument Sans, Spline Sans Mono).
- Material Symbols Outlined.

---

## 14. Catatan Implementasi Lanjutan (di luar tahap ini)

- **Token → tema aplikasi:** pindahkan token warna, radius, spacing, font, ukuran teks, dan motion dari `tailwind.config.js` inline ke konfigurasi tema/CSS variables aplikasi agar konsisten di seluruh halaman.
- **Komponen Blade:** pecah header, footer, page banner, section header, badge, tombol, dan varian kartu menjadi komponen dapat pakai ulang sesuai `AGENTS.md`.
- **Gambar:** pindahkan aset gambar dari data URI ke `public/` atau storage aplikasi dan gunakan komponen gambar yang tepat.
- **Filter & navigasi:** logika filter tab dan drawer mobile saat ini berupa JavaScript vanilla di prototipe; di aplikasi Laravel dapat dipertahankan dengan Alpine.js atau dipindahkan ke sisi server.
- **Cakupan yang belum tersedia di Stitch:** mode gelap belum diterapkan pada layar; belum ada desain untuk panel admin, formulir input, pencarian, paginasi, halaman detail berita/prodi, maupun state kosong/error. Perlakukan sebagai kebutuhan baru yang harus mengikuti token sistem desain ini.
