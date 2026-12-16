<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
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

        $modules = [
            [
                'title' => 'Berita',
                'description' => 'Kelola berita dan publikasi kampus.',
                'icon' => 'newspaper',
                'route' => route('admin.news.index'),
                'count' => Post::ofType(Post::TYPE_NEWS)->count(),
                'count_label' => 'berita',
                'roles' => [User::ROLE_ADMIN, User::ROLE_EDITOR],
            ],
            [
                'title' => 'Pengumuman',
                'description' => 'Kelola pengumuman resmi kampus.',
                'icon' => 'campaign',
                'route' => route('admin.announcements.index'),
                'count' => Post::ofType(Post::TYPE_ANNOUNCEMENT)->count(),
                'count_label' => 'pengumuman',
                'roles' => [User::ROLE_ADMIN, User::ROLE_EDITOR],
            ],
            [
                'title' => 'Hero Slider',
                'description' => 'Atur slide utama halaman beranda.',
                'icon' => 'view_carousel',
                'route' => route('admin.hero-slides.index'),
                'count' => HeroSlide::count(),
                'count_label' => 'slide',
                'roles' => [User::ROLE_ADMIN],
            ],
            [
                'title' => 'Profil Institusi',
                'description' => 'Perbarui sejarah, identitas, dan statistik profil.',
                'icon' => 'account_balance',
                'route' => route('admin.pages.edit', ['page' => 'profil']),
                'count' => Page::where('slug', 'profil')->count(),
                'count_label' => 'halaman',
                'roles' => [User::ROLE_ADMIN],
            ],
            [
                'title' => 'Sambutan Pimpinan',
                'description' => 'Perbarui sambutan direktur di beranda.',
                'icon' => 'record_voice_over',
                'route' => route('admin.pages.edit', ['page' => 'sambutan-pimpinan']),
                'count' => Page::where('slug', 'sambutan-pimpinan')->count(),
                'count_label' => 'halaman',
                'roles' => [User::ROLE_ADMIN],
            ],
            [
                'title' => 'Visi & Misi',
                'description' => 'Perbarui visi, misi, dan tujuan strategis.',
                'icon' => 'flag',
                'route' => route('admin.pages.edit', ['page' => 'visi-misi']),
                'count' => Page::where('slug', 'visi-misi')->count(),
                'count_label' => 'halaman',
                'roles' => [User::ROLE_ADMIN],
            ],
            [
                'title' => 'Program Studi',
                'description' => 'Kelola informasi program studi.',
                'icon' => 'school',
                'route' => route('admin.study-programs.index'),
                'count' => StudyProgram::count(),
                'count_label' => 'prodi',
                'roles' => [User::ROLE_ADMIN],
            ],
            [
                'title' => 'Fasilitas',
                'description' => 'Kelola daftar fasilitas kampus.',
                'icon' => 'apartment',
                'route' => route('admin.facilities.index'),
                'count' => Facility::count(),
                'count_label' => 'fasilitas',
                'roles' => [User::ROLE_ADMIN],
            ],
            [
                'title' => 'Testimoni',
                'description' => 'Kelola testimoni alumni dan mitra.',
                'icon' => 'format_quote',
                'route' => route('admin.testimonials.index'),
                'count' => Testimonial::count(),
                'count_label' => 'testimoni',
                'roles' => [User::ROLE_ADMIN],
            ],
            [
                'title' => 'Tautan Sistem Informasi',
                'description' => 'Atur tautan layanan pada footer.',
                'icon' => 'link',
                'route' => route('admin.site-links.index'),
                'count' => SiteLink::count(),
                'count_label' => 'tautan',
                'roles' => [User::ROLE_ADMIN],
            ],
            [
                'title' => 'Agenda Kegiatan',
                'description' => 'Kelola agenda seminar, workshop, dan lomba.',
                'icon' => 'event',
                'route' => route('admin.events.index'),
                'count' => Event::count(),
                'count_label' => 'agenda',
                'roles' => [User::ROLE_ADMIN],
            ],
            [
                'title' => 'Manajemen Pengguna',
                'description' => 'Kelola akun admin dan editor portal.',
                'icon' => 'manage_accounts',
                'route' => route('admin.users.index'),
                'count' => User::count(),
                'count_label' => 'pengguna',
                'roles' => [User::ROLE_ADMIN],
            ],
        ];

        $modules = array_values(array_filter(
            $modules,
            fn (array $module): bool => in_array($user->role, $module['roles'], true)
        ));

        return view('admin.dashboard', [
            'user' => $user,
            'modules' => $modules,
        ]);
    }
}
