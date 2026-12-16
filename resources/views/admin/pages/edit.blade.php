@extends('layouts.admin')

@section('title', 'Ubah '.$label.' — Panel Admin POLIBAN')

@section('content')
    @php
        $meta = is_array($page->meta) ? $page->meta : [];
        $banner = is_array($meta['banner'] ?? null) ? $meta['banner'] : [];
        $history = is_array($meta['history'] ?? null) ? $meta['history'] : [];
        $vision = is_array($meta['vision'] ?? null) ? $meta['vision'] : [];
        $paragraphs = $history['paragraphs'] ?? array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/u', trim((string) $page->content)) ?: [])));
        $statRows = old('stats', $history['stats'] ?? []);
        while (count($statRows) < 4) {
            $statRows[] = ['value' => '', 'label' => ''];
        }
        $customSubmit = 'Simpan Perubahan';
    @endphp

    <div class="flex flex-col gap-gutter-lg">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Halaman Statis', 'url' => route('admin.pages.index')],
            ['label' => $label],
        ]" />

        <x-admin.page-header eyebrow="Halaman Statis" :title="'Ubah '.$label" :description="'Slug halaman: /'.$slug.' — halaman ini tertanam pada navigasi portal publik.'" />

        <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg md:p-gutter-xl">
            @csrf
            @method('PUT')

            @if ($slug === 'profil')
                <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
                    <x-admin.input name="eyebrow" label="Eyebrow Banner" :value="$page->eyebrow ?? ($banner['eyebrow'] ?? '')" />
                    <x-admin.input name="title" label="Judul Halaman" :value="$page->title" required />
                    <div class="lg:col-span-2">
                        <x-admin.textarea name="banner_description" label="Deskripsi Banner" rows="3" :value="$banner['description'] ?? ''" />
                    </div>
                    <div class="lg:col-span-2">
                        <x-admin.input name="history_title" label="Judul Sejarah" :value="$history['title'] ?? ''" required />
                    </div>
                    <div class="lg:col-span-2">
                        <x-admin.textarea name="history_paragraphs" label="Paragraf Sejarah" rows="7" :value="implode("\n\n", $paragraphs)" required hint="Pisahkan antar paragraf dengan baris kosong." />
                    </div>
                    <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
                        <span class="font-label text-label-sm text-light-primary">Statistik Singkat</span>
                        <div class="grid grid-cols-1 gap-gutter-sm sm:grid-cols-2">
                            @foreach ($statRows as $index => $row)
                                <div class="grid grid-cols-2 gap-gutter-sm rounded border border-light-outline-variant p-gutter-sm">
                                    <x-admin.input :name="'stats['.$index.'][value]'" label="Nilai" :value="$row['value'] ?? ''" />
                                    <x-admin.input :name="'stats['.$index.'][label]'" label="Label" :value="$row['label'] ?? ''" />
                                </div>
                            @endforeach
                        </div>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Biarkan kosong untuk menghapus baris statistik.</p>
                        @error('stats')
                            <p class="font-label text-label-sm text-light-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <x-admin.image-field label="Gambar Profil" :current="$page->exists && $page->imageUrl() ? $page->imageUrl() : null" />
                    <x-admin.input name="image_alt" label="Teks Alternatif Gambar" :value="$page->image_alt" />
                </div>
            @elseif ($slug === 'sambutan-pimpinan')
                <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
                    <x-admin.input name="eyebrow" label="Eyebrow" :value="$page->eyebrow" />
                    <x-admin.input name="title" label="Judul Sambutan" :value="$page->title" required />
                    <div class="lg:col-span-2">
                        <x-admin.textarea name="paragraphs" label="Paragraf Sambutan" rows="7" :value="$page->content" required hint="Pisahkan antar paragraf dengan baris kosong." />
                    </div>
                    <x-admin.input name="leader_name" label="Nama Pimpinan" :value="$meta['leader_name'] ?? ''" required />
                    <x-admin.input name="leader_role" label="Jabatan Pimpinan" :value="$meta['leader_role'] ?? ''" required />
                    <x-admin.image-field label="Foto Pimpinan" :current="$page->exists && $page->imageUrl() ? $page->imageUrl() : null" />
                    <x-admin.input name="image_alt" label="Teks Alternatif Gambar" :value="$page->image_alt" />
                </div>
            @else
                <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
                    <x-admin.input name="eyebrow" label="Eyebrow" :value="$page->eyebrow" />
                    <x-admin.input name="title" label="Judul Halaman" :value="$page->title" required />
                    <div class="lg:col-span-2">
                        <x-admin.textarea name="content" label="Deskripsi Singkat" rows="3" :value="$page->content" />
                    </div>
                    <x-admin.input name="vision_eyebrow" label="Eyebrow Visi" :value="$vision['eyebrow'] ?? 'VISI POLIBAN'" required />
                    <x-admin.input name="vision_icon" label="Ikon Visi" :value="$vision['icon'] ?? 'visibility'" hint="Nama ikon Material Symbols, misalnya visibility atau flag." />
                    <div class="lg:col-span-2">
                        <x-admin.textarea name="vision_text" label="Teks Visi" rows="3" :value="$vision['text'] ?? ''" required />
                    </div>
                    <x-admin.textarea name="missions" label="Misi" rows="6" :value="implode("\n", $meta['missions'] ?? [])" required hint="Satu misi per baris." />
                    <x-admin.textarea name="goals" label="Tujuan Strategis" rows="6" :value="implode("\n", $meta['goals'] ?? [])" required hint="Satu tujuan per baris." />
                </div>
            @endif

            <div class="flex flex-wrap items-center gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                <x-public.button variant="primary" type="submit" size="sm" icon="save">{{ $customSubmit }}</x-public.button>
                <x-public.button variant="tertiary" size="sm" :href="route('admin.pages.index')" icon="arrow_back">Batal</x-public.button>
            </div>
        </form>
    </div>
@endsection
