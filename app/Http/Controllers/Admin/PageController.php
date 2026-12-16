<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $pages = Page::query()
            ->whereIn('slug', Page::STATIC_SLUGS)
            ->get()
            ->keyBy('slug');

        return view('admin.pages.index', [
            'pages' => collect(Page::STATIC_SLUGS)
                ->map(fn (string $slug): array => [
                    'slug' => $slug,
                    'label' => Page::LABELS[$slug] ?? $slug,
                    'page' => $pages->get($slug),
                ])
                ->all(),
        ]);
    }

    public function edit(string $page): View
    {
        abort_unless(in_array($page, Page::STATIC_SLUGS, true), 404);

        $record = Page::query()->where('slug', $page)->first();

        return view('admin.pages.edit', [
            'slug' => $page,
            'label' => Page::LABELS[$page] ?? $page,
            'page' => $record ?? new Page([
                'slug' => $page,
                'is_published' => true,
                'eyebrow' => '',
                'title' => '',
                'content' => '',
                'meta' => [],
            ]),
            'action' => route('admin.pages.update', ['page' => $page]),
        ]);
    }

    public function update(PageRequest $request, string $page): RedirectResponse
    {
        abort_unless(in_array($page, Page::STATIC_SLUGS, true), 404);

        $record = Page::query()->firstOrNew(['slug' => $page]);
        $data = $request->validated();
        unset($data['image']);

        $attributes = [
            'eyebrow' => $data['eyebrow'] ?? null,
            'title' => $data['title'],
            'image_alt' => $data['image_alt'] ?? $record->image_alt,
            'is_published' => true,
        ];

        if ($request->hasFile('image')) {
            $attributes['image'] = ImageStorage::store($request->file('image'), 'uploads/pages', $record->image);
        }

        if ($page === 'profil') {
            $paragraphs = $this->splitParagraphs((string) $data['history_paragraphs']);
            $stats = collect($data['stats'] ?? [])
                ->filter(fn ($row): bool => is_array($row) && filled($row['value'] ?? null) && filled($row['label'] ?? null))
                ->map(fn (array $row): array => [
                    'value' => trim((string) $row['value']),
                    'label' => trim((string) $row['label']),
                ])
                ->values()
                ->all();

            $attributes['content'] = implode("\n\n", $paragraphs);
            $attributes['meta'] = [
                'banner' => [
                    'eyebrow' => $data['eyebrow'] ?? null,
                    'title' => $data['title'],
                    'description' => $data['banner_description'] ?? null,
                ],
                'history' => [
                    'title' => $data['history_title'],
                    'paragraphs' => $paragraphs,
                    'stats' => $stats,
                ],
            ];
        } elseif ($page === 'sambutan-pimpinan') {
            $attributes['content'] = trim((string) $data['paragraphs']);
            $attributes['meta'] = [
                'leader_name' => $data['leader_name'],
                'leader_role' => $data['leader_role'],
            ];
        } else {
            $attributes['content'] = $data['content'] ?? $record->content;
            $attributes['meta'] = [
                'vision' => [
                    'eyebrow' => $data['vision_eyebrow'],
                    'icon' => filled($data['vision_icon'] ?? null) ? $data['vision_icon'] : 'visibility',
                    'text' => $data['vision_text'],
                ],
                'missions' => $this->splitLines((string) $data['missions']),
                'goals' => $this->splitLines((string) $data['goals']),
            ];
        }

        $record->fill($attributes);
        $record->slug = $page;
        $record->save();

        return redirect()
            ->route('admin.pages.edit', ['page' => $page])
            ->with('success', 'Halaman '.$page.' berhasil diperbarui.');
    }

    /**
     * @return array<int, string>
     */
    private function splitParagraphs(string $text): array
    {
        $parts = preg_split('/\R\s*\R/u', trim($text)) ?: [];

        return array_values(array_filter(array_map('trim', $parts), fn (string $part): bool => $part !== ''));
    }

    /**
     * @return array<int, string>
     */
    private function splitLines(string $text): array
    {
        $parts = preg_split('/\R/u', trim($text)) ?: [];

        return array_values(array_filter(array_map('trim', $parts), fn (string $part): bool => $part !== ''));
    }
}
