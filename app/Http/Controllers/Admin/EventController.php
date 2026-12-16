<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EventRequest;
use App\Models\Event;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $query = mb_substr($query, 0, 100);

        $events = Event::query()
            ->when($query !== '', function ($builder) use ($query): void {
                $like = $this->likePattern($query);

                $builder->where(function ($nested) use ($like): void {
                    $nested->whereLike('title', $like)
                        ->orWhereLike('location', $like)
                        ->orWhereLike('category', $like)
                        ->orWhereLike('description', $like);
                });
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.index', [
            'events' => $events,
            'query' => $query,
        ]);
    }

    public function create(): View
    {
        return view('admin.events.form', [
            'event' => new Event([
                'category' => Event::CATEGORY_SEMINAR,
                'is_published' => true,
                'event_date' => now()->addWeek()->format('Y-m-d'),
            ]),
            'action' => route('admin.events.store'),
            'method' => 'POST',
        ]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? UniqueSlug::generate(Event::class, $data['title'], fallback: 'agenda');

        Event::create($data);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Agenda kegiatan berhasil ditambahkan.');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.form', [
            'event' => $event,
            'action' => route('admin.events.update', $event),
            'method' => 'PUT',
        ]);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $data = $request->validated();

        if (empty($data['slug'])) {
            $data['slug'] = UniqueSlug::generate(Event::class, $data['title'], ignoreId: $event->getKey(), fallback: 'agenda');
        }

        $event->update($data);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Agenda kegiatan berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Agenda kegiatan berhasil dihapus.');
    }

    private function likePattern(string $term): string
    {
        return '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';
    }
}
