@extends('layouts.admin')

@section('title', ($link->exists ? 'Ubah' : 'Tambah').' Tautan — Panel Admin POLIBAN')

@section('content')
    @php $isEdit = $link->exists; @endphp
    <div class="flex flex-col gap-gutter-lg">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Tautan Sistem Informasi', 'url' => route('admin.site-links.index')],
            ['label' => $isEdit ? 'Ubah' : 'Tambah'],
        ]" />

        <x-admin.page-header eyebrow="Konten Portal" :title="($isEdit ? 'Ubah' : 'Tambah').' Tautan'" />

        <form method="POST" action="{{ $action }}" class="flex flex-col gap-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg md:p-gutter-xl">
            @csrf
            @method($method)

            <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
                <x-admin.input name="label" label="Label Tautan" :value="$link->label" required />
                <x-admin.input name="url" label="URL" :value="$link->url" required placeholder="https://... atau /halaman" hint="Gunakan URL lengkap diawali https://, path internal diawali /, atau mailto:." />
                <x-admin.input name="group" label="Grup" :value="$link->group" required placeholder="layanan" />
                <x-admin.input name="icon" label="Ikon Material Symbols" :value="$link->icon" placeholder="mis. school" />
                <x-admin.input type="number" name="sort_order" label="Urutan" :value="$link->sort_order" min="0" max="65535" />
                <div class="flex items-end">
                    <x-admin.checkbox name="is_active" label="Tautan aktif" :checked="$link->is_active" hint="Hanya tautan aktif yang tampil di footer." />
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                <x-public.button variant="primary" type="submit" size="sm" icon="save">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Tautan' }}</x-public.button>
                <x-public.button variant="tertiary" size="sm" :href="route('admin.site-links.index')" icon="arrow_back">Batal</x-public.button>
            </div>
        </form>
    </div>
@endsection
