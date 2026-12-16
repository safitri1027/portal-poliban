<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard admin/editor dengan modul sesuai role.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $modules = $user->isAdmin()
            ? [
                ['title' => 'Berita', 'description' => 'Kelola berita dan publikasi kampus.', 'icon' => 'newspaper'],
                ['title' => 'Pengumuman', 'description' => 'Kelola pengumuman resmi kampus.', 'icon' => 'campaign'],
                ['title' => 'Hero Slider', 'description' => 'Atur slide utama halaman beranda.', 'icon' => 'view_carousel'],
                ['title' => 'Profil & Sambutan', 'description' => 'Perbarui profil institusi dan sambutan pimpinan.', 'icon' => 'account_balance'],
                ['title' => 'Visi & Misi', 'description' => 'Perbarui visi, misi, dan tujuan strategis.', 'icon' => 'flag'],
                ['title' => 'Program Studi', 'description' => 'Kelola informasi program studi.', 'icon' => 'school'],
                ['title' => 'Fasilitas', 'description' => 'Kelola daftar fasilitas kampus.', 'icon' => 'apartment'],
                ['title' => 'Testimoni', 'description' => 'Kelola testimoni alumni dan mitra.', 'icon' => 'format_quote'],
                ['title' => 'Tautan Sistem Informasi', 'description' => 'Atur tautan layanan pada footer.', 'icon' => 'link'],
                ['title' => 'Agenda Kegiatan', 'description' => 'Kelola agenda seminar, workshop, dan lomba.', 'icon' => 'event'],
            ]
            : [
                ['title' => 'Berita', 'description' => 'Kelola berita dan publikasi kampus.', 'icon' => 'newspaper'],
                ['title' => 'Pengumuman', 'description' => 'Kelola pengumuman resmi kampus.', 'icon' => 'campaign'],
            ];

        return view('admin.dashboard', [
            'user' => $user,
            'modules' => $modules,
        ]);
    }
}
