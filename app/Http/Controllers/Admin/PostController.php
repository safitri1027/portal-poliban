<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\ImageStorage;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Post::class);

        $type = $this->typeFromRoute($request);
        $query = trim((string) $request->query('q', ''));
        $query = mb_substr($query, 0, 100);

        $posts = Post::query()
            ->ofType($type)
            ->with('author')
            ->when($query !== '', function ($builder) use ($query): void {
                $like = $this->likePattern($query);

                $builder->where(function ($nested) use ($like): void {
                    $nested->whereLike('title', $like)
                        ->orWhereLike('excerpt', $like)
                        ->orWhereLike('category', $like)
                        ->orWhereLike('body', $like);
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'type' => $type,
            'label' => Post::typeLabel($type),
            'routePrefix' => $this->routePrefix($type),
            'posts' => $posts,
            'query' => $query,
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Post::class);

        $type = $this->typeFromRoute($request);

        return view('admin.posts.form', [
            'type' => $type,
            'label' => Post::typeLabel($type),
            'routePrefix' => $this->routePrefix($type),
            'post' => new Post([
                'published_at' => now()->startOfMinute(),
                'is_featured' => false,
            ]),
            'action' => route($this->routePrefix($type).'.store'),
            'method' => 'POST',
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $this->authorize('create', Post::class);

        $type = $this->typeFromRoute($request);
        $data = $request->validated();
        unset($data['image']);

        $data['type'] = $type;
        $data['author_id'] = $request->user()->id;
        $data['slug'] = $data['slug'] ?? UniqueSlug::generate(Post::class, $data['title'], fallback: 'berita');

        if ($request->hasFile('image')) {
            $data['image'] = ImageStorage::store($request->file('image'), 'uploads/posts');
        }

        Post::create($data);

        return redirect()
            ->route($this->routePrefix($type).'.index')
            ->with('success', Post::typeLabel($type).' berhasil ditambahkan.');
    }

    public function edit(Request $request, Post $post): View
    {
        $this->authorize('update', $post);

        $type = $this->typeFromRoute($request);
        abort_unless($post->type === $type, 404);

        return view('admin.posts.form', [
            'type' => $type,
            'label' => Post::typeLabel($type),
            'routePrefix' => $this->routePrefix($type),
            'post' => $post,
            'action' => route($this->routePrefix($type).'.update', $post),
            'method' => 'PUT',
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post);

        $type = $this->typeFromRoute($request);
        abort_unless($post->type === $type, 404);

        $data = $request->validated();
        unset($data['image']);

        if (empty($data['slug'])) {
            $data['slug'] = UniqueSlug::generate(Post::class, $data['title'], ignoreId: $post->getKey(), fallback: 'berita');
        }

        if ($request->hasFile('image')) {
            $data['image'] = ImageStorage::store($request->file('image'), 'uploads/posts', $post->image);
        }

        $post->update($data);

        return redirect()
            ->route($this->routePrefix($type).'.index')
            ->with('success', Post::typeLabel($type).' berhasil diperbarui.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);

        $type = $this->typeFromRoute($request);
        abort_unless($post->type === $type, 404);

        ImageStorage::delete($post->image);
        $post->delete();

        return redirect()
            ->route($this->routePrefix($type).'.index')
            ->with('success', Post::typeLabel($type).' berhasil dihapus.');
    }

    private function typeFromRoute(Request $request): string
    {
        return str_starts_with((string) $request->route()->getName(), 'admin.announcements')
            ? Post::TYPE_ANNOUNCEMENT
            : Post::TYPE_NEWS;
    }

    private function routePrefix(string $type): string
    {
        return $type === Post::TYPE_ANNOUNCEMENT ? 'admin.announcements' : 'admin.news';
    }

    private function likePattern(string $term): string
    {
        return '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';
    }
}
