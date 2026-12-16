<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class SeedersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'portal.admin.email' => 'admin.uji@poliban.ac.id',
            'portal.admin.password' => 'RahasiaAdmin2026!',
        ]);
    }

    public function test_database_seeder_mengisi_seluruh_kebutuhan_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, User::where('email', 'admin.uji@poliban.ac.id')->count());
        $this->assertSame(3, HeroSlide::count());
        $this->assertSame(3, Page::count());
        $this->assertSame(9, Post::ofType(Post::TYPE_NEWS)->count());
        $this->assertSame(4, Post::ofType(Post::TYPE_ANNOUNCEMENT)->count());
        $this->assertSame(1, Post::featured()->count());
        $this->assertSame(9, StudyProgram::count());
        $this->assertSame(6, Facility::count());
        $this->assertSame(3, Testimonial::count());
        $this->assertSame(5, SiteLink::count());
        $this->assertSame(5, Event::count());
    }

    public function test_admin_awal_diambil_dari_env_dengan_password_ter_hash(): void
    {
        $this->seed(AdminUserSeeder::class);

        $admin = User::where('email', 'admin.uji@poliban.ac.id')->firstOrFail();

        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertNotSame('RahasiaAdmin2026!', $admin->password);
        $this->assertTrue(Hash::check('RahasiaAdmin2026!', $admin->password));
    }

    public function test_admin_user_seeder_gagal_jika_env_kosong(): void
    {
        config([
            'portal.admin.email' => '',
            'portal.admin.password' => '',
        ]);

        $this->expectException(RuntimeException::class);
        $this->seed(AdminUserSeeder::class);
    }

    public function test_seeder_idempoten_saat_dijalankan_dua_kali(): void
    {
        $this->seed(DatabaseSeeder::class);

        $counts = [
            'users' => User::count(),
            'hero_slides' => HeroSlide::count(),
            'pages' => Page::count(),
            'posts' => Post::count(),
            'study_programs' => StudyProgram::count(),
            'facilities' => Facility::count(),
            'testimonials' => Testimonial::count(),
            'site_links' => SiteLink::count(),
            'events' => Event::count(),
        ];

        $this->seed(DatabaseSeeder::class);

        foreach ($counts as $table => $count) {
            $this->assertSame($count, match ($table) {
                'users' => User::count(),
                'hero_slides' => HeroSlide::count(),
                'pages' => Page::count(),
                'posts' => Post::count(),
                'study_programs' => StudyProgram::count(),
                'facilities' => Facility::count(),
                'testimonials' => Testimonial::count(),
                'site_links' => SiteLink::count(),
                'events' => Event::count(),
            }, "Jumlah data tabel {$table} berubah saat seeder dijalankan ulang.");
        }

        $this->assertSame(1, User::where('role', User::ROLE_ADMIN)->count());
        $this->assertSame(1, Post::featured()->count());
    }

    public function test_post_terbit_memiliki_penulis_dan_konten_lengkap(): void
    {
        $this->seed(DatabaseSeeder::class);

        $post = Post::where('slug', 'gubernur-kalsel-kunjungi-innovation-career-expo-poliban-2026')
            ->firstOrFail();

        $this->assertSame(Post::TYPE_NEWS, $post->type);
        $this->assertTrue($post->is_featured);
        $this->assertNotNull($post->author_id);
        $this->assertSame('admin.uji@poliban.ac.id', $post->author->email);
        $this->assertStringContainsString("\n\n", $post->body);
        $this->assertNotNull($post->published_at);
    }
}
