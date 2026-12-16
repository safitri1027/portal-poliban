@extends('layouts.admin')

@section('title', ($testimonial->exists ? 'Ubah' : 'Tambah').' Testimoni — Panel Admin POLIBAN')

@section('content')
    @php $isEdit = $testimonial->exists; @endphp
    <div class="flex flex-col gap-gutter-lg">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Testimoni', 'url' => route('admin.testimonials.index')],
            ['label' => $isEdit ? 'Ubah' : 'Tambah'],
        ]" />

        <x-admin.page-header eyebrow="Konten Portal" :title="($isEdit ? 'Ubah' : 'Tambah').' Testimoni'" />

        <form method="POST" action="{{ $action }}" class="flex flex-col gap-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg md:p-gutter-xl">
            @csrf
            @method($method)

            <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
                <div class="lg:col-span-2">
                    <x-admin.textarea name="quote" label="Kutipan" rows="4" :value="$testimonial->quote" required />
                </div>
                <x-admin.input name="name" label="Nama" :value="$testimonial->name" required />
                <x-admin.input name="role" label="Jabatan / Asal" :value="$testimonial->role" required />
                <x-admin.input type="number" name="sort_order" label="Urutan" :value="$testimonial->sort_order" min="0" max="65535" />
                <div class="flex items-end">
                    <x-admin.checkbox name="is_published" label="Terbitkan testimoni" :checked="$testimonial->is_published" hint="Hanya testimoni terbit yang tampil di beranda." />
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                <x-public.button variant="primary" type="submit" size="sm" icon="save">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Testimoni' }}</x-public.button>
                <x-public.button variant="tertiary" size="sm" :href="route('admin.testimonials.index')" icon="arrow_back">Batal</x-public.button>
            </div>
        </form>
    </div>
@endsection
