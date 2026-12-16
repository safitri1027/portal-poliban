<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_tamu_dapat_membuka_halaman_login(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke Panel Admin')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="_token"', false);
    }

    public static function roleProvider(): array
    {
        return [
            'admin' => [User::ROLE_ADMIN],
            'editor' => [User::ROLE_EDITOR],
        ];
    }

    #[DataProvider('roleProvider')]
    public function test_admin_dan_editor_dapat_login(string $role): void
    {
        $user = User::factory()->create([
            'role' => $role,
            'password' => 'Rahasia123!',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'Rahasia123!',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_hasil_seeder_dapat_login(): void
    {
        config([
            'portal.admin.email' => 'admin.seed@poliban.ac.id',
            'portal.admin.password' => 'SeedAdmin2026!',
        ]);

        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin.seed@poliban.ac.id')->firstOrFail();

        $response = $this->post('/login', [
            'email' => 'admin.seed@poliban.ac.id',
            'password' => 'SeedAdmin2026!',
            'remember' => '1',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_gagal_dengan_kredensial_salah(): void
    {
        $user = User::factory()->create([
            'password' => 'SandiBenar123',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'SandiSalah123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_memerlukan_email_dan_password(): void
    {
        $response = $this->from('/login')->post('/login', []);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_percobaan_login_dibatasi_setelah_lima_kali_gagal(): void
    {
        $user = User::factory()->create([
            'password' => 'SandiBenar123',
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'SandiSalah123',
            ])->assertSessionHasErrors('email');
        }

        $this->assertGuest();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'SandiBenar123',
        ]);

        $response->assertStatus(429);
        $response->assertSee('Terlalu banyak percobaan login');
        $this->assertGuest();
    }

    public function test_pengguna_dapat_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_tamu_diarahkan_ke_login_saat_mengakses_halaman_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/pengguna')->assertRedirect('/login');
    }

    public function test_pengguna_terautentikasi_diarahkan_dari_halaman_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/login')
            ->assertRedirect('/admin');
    }

    public function test_tidak_ada_registrasi_publik(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.com',
            'password' => 'Rahasia123!',
            'password_confirmation' => 'Rahasia123!',
        ])->assertNotFound();
    }
}
