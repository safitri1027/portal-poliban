@extends('layouts.admin')

@section('title', ($program->exists ? 'Ubah' : 'Tambah').' Program Studi — Panel Admin POLIBAN')

@section('content')
    @php $isEdit = $program->exists; @endphp
    <div class="flex flex-col gap-gutter-lg">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Program Studi', 'url' => route('admin.study-programs.index')],
            ['label' => $isEdit ? 'Ubah' : 'Tambah'],
        ]" />

        <x-admin.page-header eyebrow="Konten Portal" :title="($isEdit ? 'Ubah' : 'Tambah').' Program Studi'" />

        <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg md:p-gutter-xl">
            @csrf
            @method($method)

            <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
                <x-admin.input name="department" label="Kode Jurusan" :value="$program->department" required placeholder="mis. sipil, mesin, elektro, bisnis" />
                <x-admin.input name="department_name" label="Nama Jurusan" :value="$program->department_name" required placeholder="mis. Jurusan Teknik Sipil & Kebumian" />
                <x-admin.input name="name" label="Nama Program Studi" :value="$program->name" required />
                <x-admin.input name="slug" label="Slug URL" :value="$program->slug" hint="Kosongkan untuk membuat slug otomatis dari nama." />
                <x-admin.input name="degree" label="Jenjang" :value="$program->degree" required placeholder="mis. Diploma III (D3) atau Sarjana Terapan (D4)" />
                <x-admin.input name="accreditation" label="Akreditasi / Catatan" :value="$program->accreditation" />
                <x-admin.input name="duration" label="Masa Studi" :value="$program->duration" placeholder="mis. 6 Semester" />
                <x-admin.input type="number" name="sort_order" label="Urutan" :value="$program->sort_order" min="0" max="65535" />
                <div class="lg:col-span-2">
                    <x-admin.textarea name="description" label="Deskripsi" rows="5" :value="$program->description" required />
                </div>
                <x-admin.image-field label="Gambar Program Studi" :current="$isEdit ? $program->imageUrl() : null" />
                <x-admin.input name="image_alt" label="Teks Alternatif Gambar" :value="$program->image_alt" />
                <div class="lg:col-span-2">
                    <x-admin.checkbox name="is_published" label="Terbitkan program studi" :checked="$program->is_published" hint="Hanya program studi terbit yang tampil di portal publik." />
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                <x-public.button variant="primary" type="submit" size="sm" icon="save">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Program Studi' }}</x-public.button>
                <x-public.button variant="tertiary" size="sm" :href="route('admin.study-programs.index')" icon="arrow_back">Batal</x-public.button>
            </div>
        </form>
    </div>
@endsection
