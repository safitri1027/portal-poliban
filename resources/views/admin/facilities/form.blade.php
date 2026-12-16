@extends('layouts.admin')

@section('title', ($facility->exists ? 'Ubah' : 'Tambah').' Fasilitas — Panel Admin POLIBAN')

@section('content')
    @php $isEdit = $facility->exists; @endphp
    <div class="flex flex-col gap-gutter-lg">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Fasilitas', 'url' => route('admin.facilities.index')],
            ['label' => $isEdit ? 'Ubah' : 'Tambah'],
        ]" />

        <x-admin.page-header eyebrow="Konten Portal" :title="($isEdit ? 'Ubah' : 'Tambah').' Fasilitas'" />

        <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg md:p-gutter-xl">
            @csrf
            @method($method)

            <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
                <x-admin.input name="title" label="Nama Fasilitas" :value="$facility->title" required />
                <x-admin.input name="slug" label="Slug URL" :value="$facility->slug" hint="Kosongkan untuk membuat slug otomatis dari nama." />
                <x-admin.input name="category" label="Kategori / Eyebrow" :value="$facility->category" placeholder="mis. LITERASI & RISET" />
                <x-admin.input name="icon" label="Ikon Material Symbols" :value="$facility->icon" placeholder="mis. menu_book" />
                <div class="lg:col-span-2">
                    <x-admin.textarea name="description" label="Deskripsi" rows="5" :value="$facility->description" required />
                </div>
                <x-admin.image-field label="Gambar Fasilitas" :current="$isEdit ? $facility->imageUrl() : null" />
                <x-admin.input name="image_alt" label="Teks Alternatif Gambar" :value="$facility->image_alt" />
                <x-admin.input type="number" name="sort_order" label="Urutan" :value="$facility->sort_order" min="0" max="65535" />
                <div class="flex items-end">
                    <x-admin.checkbox name="is_published" label="Terbitkan fasilitas" :checked="$facility->is_published" hint="Hanya fasilitas terbit yang tampil di portal publik." />
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                <x-public.button variant="primary" type="submit" size="sm" icon="save">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</x-public.button>
                <x-public.button variant="tertiary" size="sm" :href="route('admin.facilities.index')" icon="arrow_back">Batal</x-public.button>
            </div>
        </form>
    </div>
@endsection
