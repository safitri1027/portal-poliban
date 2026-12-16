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
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_seluruh_tabel_dan_kolom_sesuai_prd(): void
    {
        $expectedColumns = [
            'users' => ['id', 'name', 'email', 'email_verified_at', 'password', 'role', 'remember_token', 'created_at', 'updated_at'],
            'hero_slides' => ['id', 'badge', 'title', 'description', 'image', 'image_alt', 'is_active', 'sort_order', 'created_at', 'updated_at'],
            'pages' => ['id', 'slug', 'eyebrow', 'title', 'content', 'meta', 'image', 'image_alt', 'is_published', 'created_at', 'updated_at'],
            'posts' => ['id', 'author_id', 'type', 'title', 'slug', 'excerpt', 'body', 'category', 'image', 'image_alt', 'is_featured', 'published_at', 'created_at', 'updated_at'],
            'study_programs' => ['id', 'department', 'department_name', 'name', 'slug', 'degree', 'accreditation', 'duration', 'description', 'image', 'image_alt', 'is_published', 'sort_order', 'created_at', 'updated_at'],
            'facilities' => ['id', 'title', 'slug', 'category', 'icon', 'description', 'image', 'image_alt', 'is_published', 'sort_order', 'created_at', 'updated_at'],
            'testimonials' => ['id', 'quote', 'name', 'role', 'is_published', 'sort_order', 'created_at', 'updated_at'],
            'site_links' => ['id', 'label', 'url', 'group', 'icon', 'is_active', 'sort_order', 'created_at', 'updated_at'],
            'events' => ['id', 'title', 'slug', 'category', 'description', 'location', 'event_date', 'start_time', 'end_time', 'cta_label', 'cta_url', 'is_published', 'created_at', 'updated_at'],
        ];

        foreach ($expectedColumns as $table => $columns) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} tidak ditemukan.");
            $this->assertTrue(
                Schema::hasColumns($table, $columns),
                "Kolom tabel {$table} tidak sesuai PRD."
            );
        }
    }

    public function test_semua_factory_dapat_membuat_data(): void
    {
        $this->assertInstanceOf(User::class, User::factory()->admin()->create());
        $this->assertInstanceOf(HeroSlide::class, HeroSlide::factory()->create());
        $this->assertInstanceOf(Page::class, Page::factory()->create());
        $this->assertInstanceOf(Post::class, Post::factory()->news()->featured()->create());
        $this->assertInstanceOf(StudyProgram::class, StudyProgram::factory()->create());
        $this->assertInstanceOf(Facility::class, Facility::factory()->create());
        $this->assertInstanceOf(Testimonial::class, Testimonial::factory()->create());
        $this->assertInstanceOf(SiteLink::class, SiteLink::factory()->create());
        $this->assertInstanceOf(Event::class, Event::factory()->create());
    }

    public function test_user_memiliki_relasi_has_many_post(): void
    {
        $author = User::factory()->admin()->create();
        $post = Post::factory()->for($author, 'author')->create();

        $this->assertCount(1, $author->fresh()->posts);
        $this->assertTrue($post->fresh()->author->is($author));
    }

    public function test_post_tetap_ada_dan_author_id_null_saat_user_dihapus(): void
    {
        $author = User::factory()->create();
        $post = Post::factory()->for($author, 'author')->create();

        $author->delete();

        $this->assertNull($post->fresh()->author_id);
        $this->assertNull($post->fresh()->author);
    }

    public function test_slug_unik_pada_tabel_yang_memilikinya(): void
    {
        Page::factory()->create(['slug' => 'profil-duplikat']);

        $this->expectException(QueryException::class);
        Page::factory()->create(['slug' => 'profil-duplikat']);
    }

    public function test_cast_json_boolean_datetime_dan_date_bekerja(): void
    {
        $page = Page::factory()->create([
            'meta' => ['vision' => 'Visi Uji', 'missions' => ['Misi 1']],
            'is_published' => false,
        ]);

        $this->assertSame(['vision' => 'Visi Uji', 'missions' => ['Misi 1']], $page->fresh()->meta);
        $this->assertFalse($page->fresh()->is_published);

        $post = Post::factory()->draft()->create();
        $this->assertNull($post->published_at);

        $event = Event::factory()->create([
            'event_date' => '2026-12-18',
            'start_time' => '09:00:00',
            'end_time' => '12:30:00',
        ]);

        $freshEvent = $event->fresh();
        $this->assertInstanceOf(Carbon::class, $freshEvent->event_date);
        $this->assertSame('2026-12-18', $freshEvent->event_date->toDateString());
        $this->assertTrue($freshEvent->is_published);
    }

    public function test_scope_post_published_type_dan_featured(): void
    {
        Post::factory()->create(['published_at' => now()->subDay()]);
        Post::factory()->draft()->create();
        Post::factory()->announcement()->featured()->create(['published_at' => now()->subDays(2)]);

        $this->assertSame(2, Post::published()->count());
        $this->assertSame(1, Post::ofType(Post::TYPE_ANNOUNCEMENT)->count());
        $this->assertSame(1, Post::featured()->count());
    }
}
