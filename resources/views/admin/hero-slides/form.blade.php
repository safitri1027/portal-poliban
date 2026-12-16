@extends('layouts.admin')

@section('title', ($slide->exists ? 'Ubah' : 'Tambah').' Slide Hero — Panel Admin POLIBAN')

@section('content')
    @php $isEdit = $slide->exists; @endphp
    <div class="flex flex-col gap-gutter-lg">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Hero Slider', 'url' => route('admin.hero-slides.index')],
            ['label' => $isEdit ? 'Ubah' : 'Tambah'],
        ]" />

        <x-admin.page-header eyebrow="Konten Beranda" :title="($isEdit ? 'Ubah' : 'Tambah').' Slide Hero'" />

        <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg md:p-gutter-xl">
            @csrf
            @method($method)

            <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
                <x-admin.input name="badge" label="Label Slide" :value="$slide->badge" placeholder="Misalnya: Fasilitas Vokasi Modern" />
                <x-admin.input name="title" label="Judul" :value="$slide->title" required />
                <div class="lg:col-span-2">
                    <x-admin.textarea name="description" label="Deskripsi" rows="4" :value="$slide->description" />
                </div>
                <x-admin.image-field label="Gambar Slide" :current="$isEdit ? $slide->imageUrl() : null" :required="! $isEdit" />
                <x-admin.input name="image_alt" label="Teks Alternatif Gambar" :value="$slide->image_alt" />
                <x-admin.input type="number" name="sort_order" label="Urutan" :value="$slide->sort_order" min="0" max="65535" />
                <div class="flex items-end">
                    <x-admin.checkbox name="is_active" label="Slide aktif" :checked="$slide->is_active" hint="Hanya slide aktif yang tampil di beranda." />
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                <x-public.button variant="primary" type="submit" size="sm" icon="save">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Slide' }}</x-public.button>
                <x-public.button variant="tertiary" size="sm" :href="route('admin.hero-slides.index')" icon="arrow_back">Batal</x-public.button>
            </div>
        </form>
    </div>
@endsection
