<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $slides = HeroSlide::query()
            ->active()
            ->ordered()
            ->get()
            ->map(fn (HeroSlide $slide): array => [
                'badge' => $slide->badge ?: 'Informasi Kampus',
                'badge_icon' => 'verified',
                'title' => $slide->title,
                'description' => $slide->description ?? '',
                'image' => $slide->imageUrl(asset('images/hero_kampus_poliban.jpg')),
                'alt' => $slide->image_alt ?: $slide->title,
            ])
            ->all();

        $stats = [
            ['value' => (string) StudyProgram::published()->distinct()->count('department'), 'label' => 'Jurusan Utama'],
            ['value' => (string) StudyProgram::published()->count(), 'label' => 'Program Studi'],
            ['value' => (string) Facility::published()->count(), 'label' => 'Fasilitas Kampus'],
            ['value' => (string) Event::published()->count(), 'label' => 'Agenda Kegiatan'],
        ];

        $latestNews = Post::query()
            ->ofType(Post::TYPE_NEWS)
            ->published()
            ->with('author')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(2)
            ->get()
            ->map(fn (Post $post): array => $this->formatPost($post))
            ->all();

        $announcements = Post::query()
            ->ofType(Post::TYPE_ANNOUNCEMENT)
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get()
            ->values()
            ->map(function (Post $post, int $index): array {
                $date = $post->published_at?->format('Y-m-d') ?? now()->format('Y-m-d');

                return [
                    'slug' => $post->slug,
                    'category' => $post->category ?: 'Umum',
                    'badge_variant' => $index % 3 === 0 ? 'accent' : 'neutral',
                    'date' => $this->formatTanggal($date, 'short'),
                    'title' => $post->title,
                ];
            })
            ->all();

        $homeFacilities = Facility::query()
            ->published()
            ->ordered()
            ->limit(3)
            ->get()
            ->map(fn (Facility $facility): array => $this->formatFacility($facility))
            ->all();

        $testimonials = Testimonial::query()
            ->published()
            ->ordered()
            ->get()
            ->map(fn (Testimonial $testimonial): array => [
                'quote' => $testimonial->quote,
                'name' => $testimonial->name,
                'role' => $testimonial->role,
            ])
            ->all();

        $departments = $this->departments();

        return view('pages.home', [
            'slides' => $slides,
            'stats' => $stats,
            'welcome' => $this->welcome(),
            'departments' => $departments,
            'totalPrograms' => StudyProgram::published()->count(),
            'latestNews' => $latestNews,
            'announcements' => $announcements,
            'homeFacilities' => $homeFacilities,
            'testimonials' => $testimonials,
        ]);
    }

    public function profile(): View
    {
        $profilePage = Page::query()->published()->where('slug', 'profil')->first();

        abort_if($profilePage === null, 404);

        $visionPage = Page::query()->published()->where('slug', 'visi-misi')->first();
        $profileMeta = is_array($profilePage->meta) ? $profilePage->meta : [];
        $banner = is_array($profileMeta['banner'] ?? null) ? $profileMeta['banner'] : [];
        $history = is_array($profileMeta['history'] ?? null) ? $profileMeta['history'] : [];
        $visionMeta = is_array($visionPage?->meta) ? $visionPage->meta : [];
        $vision = is_array($visionMeta['vision'] ?? null) ? $visionMeta['vision'] : [];

        $paragraphs = $history['paragraphs'] ?? $this->splitParagraphs((string) $profilePage->content);
        $stats = collect($history['stats'] ?? [])
            ->filter(fn ($stat): bool => is_array($stat) && filled($stat['value'] ?? null) && filled($stat['label'] ?? null))
            ->values()
            ->all();

        $profile = [
            'banner' => [
                'eyebrow' => $banner['eyebrow'] ?? $profilePage->eyebrow ?? 'TENTANG INSTITUSI',
                'title' => $banner['title'] ?? $profilePage->title,
                'description' => $banner['description'] ?? '',
            ],
            'history' => [
                'title' => $history['title'] ?? $profilePage->title,
                'paragraphs' => $paragraphs,
                'stats' => $stats,
                'image' => $profilePage->imageUrl(asset('images/hero_kampus_poliban.jpg')),
                'alt' => $profilePage->image_alt ?: $profilePage->title,
            ],
            'vision' => [
                'eyebrow' => $vision['eyebrow'] ?? 'VISI POLIBAN',
                'icon' => $vision['icon'] ?? 'visibility',
                'text' => $vision['text'] ?? '',
            ],
            'missions' => is_array($visionMeta['missions'] ?? null) ? $visionMeta['missions'] : [],
            'goals' => is_array($visionMeta['goals'] ?? null) ? $visionMeta['goals'] : [],
        ];

        return view('pages.profile', [
            'profile' => $profile,
        ]);
    }

    public function studyPrograms(): View
    {
        $collection = StudyProgram::query()
            ->published()
            ->ordered()
            ->get();

        $programs = $collection
            ->map(fn (StudyProgram $program): array => $this->formatProgram($program))
            ->all();

        $counts = ['all' => count($programs)];
        foreach ($programs as $program) {
            $counts[$program['dept']] = ($counts[$program['dept']] ?? 0) + 1;
        }

        $departments = [['key' => 'all', 'label' => 'Semua Jurusan']];
        foreach ($collection->groupBy('department') as $key => $items) {
            $departments[] = [
                'key' => (string) $key,
                'label' => $this->departmentLabel($items->pluck('department_name')->all()),
            ];
        }

        return view('pages.study-programs', [
            'programs' => $programs,
            'departments' => $departments,
            'counts' => $counts,
        ]);
    }

    public function facilities(): View
    {
        $facilities = Facility::query()
            ->published()
            ->ordered()
            ->get()
            ->map(fn (Facility $facility): array => $this->formatFacility($facility))
            ->all();

        return view('pages.facilities', [
            'facilities' => $facilities,
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $query = mb_substr($query, 0, 100);

        $baseQuery = Post::query()
            ->ofType(Post::TYPE_NEWS)
            ->published()
            ->with('author');

        if ($query !== '') {
            $like = $this->likePattern($query);

            $baseQuery->where(function (Builder $nested) use ($like): void {
                $nested->whereLike('title', $like)
                    ->orWhereLike('excerpt', $like)
                    ->orWhereLike('category', $like)
                    ->orWhereLike('body', $like);
            });
        }

        $featuredPost = null;

        if ($query === '') {
            $featuredPost = (clone $baseQuery)
                ->where('is_featured', true)
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->first();

            if ($featuredPost === null) {
                $featuredPost = (clone $baseQuery)
                    ->orderByDesc('published_at')
                    ->orderByDesc('id')
                    ->first();
            }
        }

        $listQuery = clone $baseQuery;

        if ($featuredPost !== null) {
            $listQuery->whereKeyNot($featuredPost->getKey());
        }

        $news = $listQuery
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        $news->through(fn (Post $post): array => $this->formatPost($post));

        return view('pages.news.index', [
            'featured' => $featuredPost !== null && $news->currentPage() === 1
                ? $this->formatPost($featuredPost)
                : null,
            'news' => $news,
            'query' => $query,
            'totalAll' => Post::query()->ofType(Post::TYPE_NEWS)->published()->count(),
        ]);
    }

    public function newsShow(string $slug): View
    {
        $news = $this->findPublishedPost(Post::TYPE_NEWS, $slug);
        $related = $this->relatedPosts(Post::TYPE_NEWS, $news);

        return view('pages.news.show', [
            'news' => $this->formatPost($news),
            'related' => array_map(fn (Post $post): array => $this->formatPost($post), $related),
            'eyebrow' => 'WARTA POLIBAN',
            'backUrl' => route('news.index'),
            'backLabel' => 'Kembali ke Semua Berita',
            'relatedTitle' => 'Berita Terkait',
        ]);
    }

    public function announcementShow(string $slug): View
    {
        $announcement = $this->findPublishedPost(Post::TYPE_ANNOUNCEMENT, $slug);
        $related = $this->relatedPosts(Post::TYPE_ANNOUNCEMENT, $announcement);

        return view('pages.news.show', [
            'news' => $this->formatPost($announcement),
            'related' => array_map(fn (Post $post): array => $this->formatPost($post), $related),
            'eyebrow' => 'PENGUMUMAN RESMI',
            'backUrl' => route('home'),
            'backLabel' => 'Kembali ke Beranda',
            'relatedTitle' => 'Pengumuman Lainnya',
        ]);
    }

    public function agenda(): View
    {
        $agenda = Event::query()
            ->published()
            ->ordered()
            ->get()
            ->map(fn (Event $event): array => $this->formatEvent($event))
            ->all();

        $counts = ['all' => count($agenda)];
        foreach ($agenda as $item) {
            $counts[$item['category']] = ($counts[$item['category']] ?? 0) + 1;
        }

        $agendaTabs = [['key' => 'all', 'label' => 'Semua Agenda']];
        foreach (Event::categoryLabels() as $key => $label) {
            $agendaTabs[] = ['key' => $key, 'label' => $label];
        }

        return view('pages.agenda', [
            'agenda' => $agenda,
            'agendaTabs' => $agendaTabs,
            'counts' => $counts,
        ]);
    }

    private function findPublishedPost(string $type, string $slug): Post
    {
        return Post::query()
            ->ofType($type)
            ->published()
            ->with('author')
            ->where('slug', $slug)
            ->firstOrFail();
    }

    /**
     * @return array<int, Post>
     */
    private function relatedPosts(string $type, Post $post): array
    {
        return Post::query()
            ->ofType($type)
            ->published()
            ->with('author')
            ->whereKeyNot($post->getKey())
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function welcome(): array
    {
        $page = Page::query()->published()->where('slug', 'sambutan-pimpinan')->first();
        $meta = is_array($page?->meta) ? $page->meta : [];
        $paragraphs = $page !== null ? $this->splitParagraphs((string) $page->content) : [];

        return [
            'eyebrow' => $page?->eyebrow ?? 'SAMBUTAN PIMPINAN KAMPUS',
            'title' => $page?->title ?? '',
            'paragraphs' => $paragraphs,
            'name' => $meta['leader_name'] ?? '',
            'role' => $meta['leader_role'] ?? '',
            'image' => $page?->imageUrl(asset('images/direktur_poliban.jpg')),
            'alt' => $page?->image_alt ?: ($page?->title ?? 'Sambutan Pimpinan'),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function departments(): array
    {
        $collection = StudyProgram::query()
            ->published()
            ->ordered()
            ->get();

        return $collection
            ->groupBy('department')
            ->map(function ($items, string $key): array {
                $label = $this->departmentLabel($items->pluck('department_name')->all());
                $levels = $items->pluck('degree')
                    ->map(function (string $degree): string {
                        return preg_match('/D[234]/i', $degree, $matches) ? strtoupper($matches[0]) : $degree;
                    })
                    ->unique()
                    ->implode(' & ');
                $first = $items->first();

                return [
                    'dept' => $key,
                    'count' => $items->count().' Program Studi',
                    'title' => $label,
                    'description' => 'Program studi: '.Str::limit($items->pluck('name')->implode(', '), 120),
                    'levels' => $levels,
                    'image' => $first->imageUrl(asset('images/prodi_sipil.jpg')),
                    'alt' => 'Jurusan '.$label,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @param  array<int, string|null>  $names
     */
    private function departmentLabel(array $names): string
    {
        return collect($names)
            ->filter()
            ->map(fn (string $name): string => trim((string) preg_replace('/^Jurusan\s+/i', '', $name)))
            ->unique()
            ->implode(' & ');
    }

    /**
     * @return array<string, mixed>
     */
    private function formatProgram(StudyProgram $program): array
    {
        $degree = $program->degree;

        return [
            'slug' => $program->slug,
            'dept' => $program->department,
            'degree' => $degree,
            'degree_variant' => preg_match('/D4|sarjana/i', $degree) ? 'accent' : 'neutral',
            'note' => $program->accreditation ?? '',
            'title' => $program->name,
            'description' => $program->description,
            'department_name' => $program->department_name,
            'duration' => $program->duration ?? '',
            'image' => $program->imageUrl(asset('images/prodi_sipil.jpg')),
            'alt' => $program->image_alt ?: $program->name,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatFacility(Facility $facility): array
    {
        return [
            'slug' => $facility->slug,
            'eyebrow' => $facility->category ?? '',
            'icon' => $facility->icon ?: 'apartment',
            'title' => $facility->title,
            'description' => $facility->description,
            'image' => $facility->imageUrl(asset('images/hero_kampus_poliban.jpg')),
            'alt' => $facility->image_alt ?: $facility->title,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatPost(Post $post): array
    {
        $date = $post->published_at?->format('Y-m-d') ?? now()->format('Y-m-d');
        $body = trim((string) $post->body);
        $paragraphs = $this->splitParagraphs($body);
        $plain = trim((string) preg_replace('/\s+/u', ' ', strip_tags($body)));
        $excerpt = $post->excerpt ?: Str::limit($plain, 180);
        $category = $post->category ?: 'Umum';

        return [
            'slug' => $post->slug,
            'type' => $post->type,
            'title' => $post->title,
            'excerpt' => $excerpt,
            'card_title' => $post->title,
            'card_excerpt' => $post->excerpt ?: Str::limit($plain, 120),
            'category' => $category,
            'rubric' => $category,
            'author' => $post->author?->name ?? 'Humas POLIBAN',
            'date' => $date,
            'date_long' => $this->formatTanggal($date, 'long'),
            'date_short' => $this->formatTanggal($date, 'short'),
            'date_upper' => $this->formatTanggal($date, 'upper'),
            'image' => $post->imageUrl(asset('images/hero_kampus_poliban.jpg')),
            'alt' => $post->image_alt ?: $post->title,
            'content' => $paragraphs,
            'reading_time' => max(2, (int) ceil(str_word_count($plain) / 180)),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatEvent(Event $event): array
    {
        $date = $event->event_date;
        $isoDate = $date?->format('Y-m-d') ?? now()->format('Y-m-d');
        $bulan = $this->bulan();
        $monthNumber = (int) substr($isoDate, 5, 2);
        $monthYear = strtoupper(mb_substr($bulan[$monthNumber] ?? '', 0, 3).' '.substr($isoDate, 0, 4));

        $start = $event->start_time ? str_replace(':', '.', substr($event->start_time, 0, 5)) : null;
        $end = $event->end_time ? str_replace(':', '.', substr($event->end_time, 0, 5)) : null;
        $time = match (true) {
            $start !== null && $end !== null => $start.' – '.$end.' WITA',
            $start !== null => $start.' WITA',
            default => 'Waktu menyusul',
        };

        $icons = [
            Event::CATEGORY_SEMINAR => 'event_available',
            Event::CATEGORY_WORKSHOP => 'build',
            Event::CATEGORY_LOMBA => 'emoji_events',
            Event::CATEGORY_MAHASISWA => 'groups',
        ];

        $isAccent = in_array($event->category, [Event::CATEGORY_SEMINAR, Event::CATEGORY_LOMBA], true);
        $meta = 'Lokasi: '.$event->location;

        if (filled($event->description)) {
            $meta .= ' • '.Str::limit($event->description, 100);
        }

        return [
            'id' => $event->slug,
            'day' => $date?->format('d') ?? '--',
            'month_year' => $monthYear,
            'category' => $event->category,
            'category_label' => Event::categoryLabel($event->category),
            'badge_variant' => in_array($event->category, [Event::CATEGORY_WORKSHOP, Event::CATEGORY_MAHASISWA], true) ? 'accent' : 'neutral',
            'time' => $time,
            'title' => $event->title,
            'meta' => $meta,
            'cta_label' => $event->cta_label ?: 'Info Kegiatan',
            'cta_icon' => $icons[$event->category] ?? 'event',
            'cta_variant' => $isAccent ? 'accent' : 'outline',
            'cta_url' => $event->cta_url ?: 'mailto:humas@poliban.ac.id?subject='.rawurlencode($event->title),
        ];
    }

    private function likePattern(string $term): string
    {
        return '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';
    }

    /**
     * @return array<int, string>
     */
    private function splitParagraphs(string $text): array
    {
        $parts = preg_split('/\R\s*\R/u', trim($text)) ?: [];

        if (count($parts) === 1 && str_contains($text, "\n")) {
            $parts = preg_split('/\R/u', trim($text)) ?: [];
        }

        return array_values(array_filter(array_map('trim', $parts), fn (string $part): bool => $part !== ''));
    }

    /**
     * @return array<int, string>
     */
    private function bulan(): array
    {
        return [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
    }

    private function formatTanggal(string $iso, string $format = 'long'): string
    {
        [$tahun, $angkaBulan, $hari] = array_map('intval', explode('-', $iso));
        $namaBulan = $this->bulan()[$angkaBulan] ?? '';

        return match ($format) {
            'short' => sprintf('%02d %s %d', $hari, mb_substr($namaBulan, 0, 3), $tahun),
            'upper' => mb_strtoupper(sprintf('%02d %s %d', $hari, $namaBulan, $tahun)),
            default => sprintf('%02d %s %d', $hari, $namaBulan, $tahun),
        };
    }
}
