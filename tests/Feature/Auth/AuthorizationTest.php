<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_admin_dapat_mengakses_dashboard_dan_manajemen_pengguna(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Selamat datang, '.$admin->name)
            ->assertSee('Role: Admin')
            ->assertSee('Manajemen Pengguna');

        $this->actingAs($admin)
            ->get('/admin/pengguna')
            ->assertOk()
            ->assertSee('Manajemen Pengguna')
            ->assertSee('Khusus Admin')
            ->assertSee('Total pengguna terdaftar')
            ->assertSee('Tambah Pengguna')
            ->assertSee('Ubah');
    }

    public function test_editor_dapat_mengakses_dashboard_tanpa_menu_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Selamat datang, '.$editor->name)
            ->assertSee('Role: Editor')
            ->assertSee('Berita')
            ->assertSee('Pengumuman')
            ->assertDontSee('/admin/pengguna')
            ->assertDontSee('Manajemen Pengguna');
    }

    public function test_editor_mendapat_403_saat_mengakses_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get('/admin/pengguna')
            ->assertForbidden();
    }

    public static function adminOnlyPagesProvider(): array
    {
        return [
            'dashboard hero' => ['/admin/hero-slider'],
            'halaman statis' => ['/admin/halaman'],
            'program studi' => ['/admin/program-studi'],
            'fasilitas' => ['/admin/fasilitas'],
            'testimoni' => ['/admin/testimoni'],
            'tautan' => ['/admin/tautan'],
            'agenda' => ['/admin/agenda'],
            'pengguna' => ['/admin/pengguna'],
        ];
    }

    #[DataProvider('adminOnlyPagesProvider')]
    public function test_editor_mendapat_403_pada_seluruh_modul_admin(string $path): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get($path)
            ->assertForbidden();
    }

    public function test_editor_dapat_mengakses_modul_berita_dan_pengumuman(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/berita')->assertOk();
        $this->actingAs($editor)->get('/admin/pengumuman')->assertOk();
        $this->actingAs($editor)->get('/admin/berita/tambah')->assertOk();
        $this->actingAs($editor)->get('/admin/pengumuman/tambah')->assertOk();
    }

    public function test_tamu_diarahkan_ke_login_dari_manajemen_pengguna(): void
    {
        $this->get('/admin/pengguna')->assertRedirect('/login');
    }

    public function test_policy_view_any_hanya_mengizinkan_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', User::class));
    }
}
