<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\ImageStorage;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $query = mb_substr($query, 0, 100);

        $programs = StudyProgram::query()
            ->when($query !== '', function ($builder) use ($query): void {
                $like = $this->likePattern($query);

                $builder->where(function ($nested) use ($like): void {
                    $nested->whereLike('name', $like)
                        ->orWhereLike('department_name', $like)
                        ->orWhereLike('degree', $like)
                        ->orWhereLike('accreditation', $like)
                        ->orWhereLike('description', $like);
                });
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'programs' => $programs,
            'query' => $query,
        ]);
    }

    public function create(): View
    {
        return view('admin.study-programs.form', [
            'program' => new StudyProgram([
                'is_published' => true,
                'sort_order' => (int) StudyProgram::max('sort_order') + 1,
            ]),
            'action' => route('admin.study-programs.store'),
            'method' => 'POST',
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        $data['slug'] = $data['slug'] ?? UniqueSlug::generate(StudyProgram::class, $data['name'], fallback: 'program-studi');

        if ($request->hasFile('image')) {
            $data['image'] = ImageStorage::store($request->file('image'), 'uploads/study-programs');
        }

        StudyProgram::create($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', [
            'program' => $studyProgram,
            'action' => route('admin.study-programs.update', $studyProgram),
            'method' => 'PUT',
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if (empty($data['slug'])) {
            $data['slug'] = UniqueSlug::generate(StudyProgram::class, $data['name'], ignoreId: $studyProgram->getKey(), fallback: 'program-studi');
        }

        if ($request->hasFile('image')) {
            $data['image'] = ImageStorage::store($request->file('image'), 'uploads/study-programs', $studyProgram->image);
        }

        $studyProgram->update($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        ImageStorage::delete($studyProgram->image);
        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }

    private function likePattern(string $term): string
    {
        return '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';
    }
}
