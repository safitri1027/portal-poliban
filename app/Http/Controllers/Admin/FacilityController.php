<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\ImageStorage;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $query = mb_substr($query, 0, 100);

        $facilities = Facility::query()
            ->when($query !== '', function ($builder) use ($query): void {
                $like = $this->likePattern($query);

                $builder->where(function ($nested) use ($like): void {
                    $nested->whereLike('title', $like)
                        ->orWhereLike('category', $like)
                        ->orWhereLike('description', $like);
                });
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'query' => $query,
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.form', [
            'facility' => new Facility([
                'is_published' => true,
                'sort_order' => (int) Facility::max('sort_order') + 1,
            ]),
            'action' => route('admin.facilities.store'),
            'method' => 'POST',
        ]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        $data['slug'] = $data['slug'] ?? UniqueSlug::generate(Facility::class, $data['title'], fallback: 'fasilitas');

        if ($request->hasFile('image')) {
            $data['image'] = ImageStorage::store($request->file('image'), 'uploads/facilities');
        }

        Facility::create($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', [
            'facility' => $facility,
            'action' => route('admin.facilities.update', $facility),
            'method' => 'PUT',
        ]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if (empty($data['slug'])) {
            $data['slug'] = UniqueSlug::generate(Facility::class, $data['title'], ignoreId: $facility->getKey(), fallback: 'fasilitas');
        }

        if ($request->hasFile('image')) {
            $data['image'] = ImageStorage::store($request->file('image'), 'uploads/facilities', $facility->image);
        }

        $facility->update($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        ImageStorage::delete($facility->image);
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil dihapus.');
    }

    private function likePattern(string $term): string
    {
        return '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';
    }
}
