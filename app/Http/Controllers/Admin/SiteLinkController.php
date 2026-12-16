<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $query = mb_substr($query, 0, 100);

        $links = SiteLink::query()
            ->when($query !== '', function ($builder) use ($query): void {
                $like = $this->likePattern($query);

                $builder->where(function ($nested) use ($like): void {
                    $nested->whereLike('label', $like)
                        ->orWhereLike('url', $like)
                        ->orWhereLike('group', $like);
                });
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.site-links.index', [
            'links' => $links,
            'query' => $query,
        ]);
    }

    public function create(): View
    {
        return view('admin.site-links.form', [
            'link' => new SiteLink([
                'group' => 'layanan',
                'is_active' => true,
                'sort_order' => (int) SiteLink::max('sort_order') + 1,
            ]),
            'action' => route('admin.site-links.store'),
            'method' => 'POST',
        ]);
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        SiteLink::create($request->validated());

        return redirect()
            ->route('admin.site-links.index')
            ->with('success', 'Tautan berhasil ditambahkan.');
    }

    public function edit(SiteLink $siteLink): View
    {
        return view('admin.site-links.form', [
            'link' => $siteLink,
            'action' => route('admin.site-links.update', $siteLink),
            'method' => 'PUT',
        ]);
    }

    public function update(SiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        $siteLink->update($request->validated());

        return redirect()
            ->route('admin.site-links.index')
            ->with('success', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        $siteLink->delete();

        return redirect()
            ->route('admin.site-links.index')
            ->with('success', 'Tautan berhasil dihapus.');
    }

    private function likePattern(string $term): string
    {
        return '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';
    }
}
