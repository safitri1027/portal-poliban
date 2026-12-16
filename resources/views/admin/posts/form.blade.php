@extends('layouts.admin')

@section('title', ($post->exists ? 'Ubah' : 'Tambah').' '.$label.' — Panel Admin POLIBAN')

@section('content')
    @php
        $isEdit = $post->exists;
        $isNews = $type === 'news';
    @endphp
    <div class="flex flex-col gap-gutter-lg">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => $label, 'url' => route($routePrefix.'.index')],
            ['label' => $isEdit ? 'Ubah' : 'Tambah'],
        ]" />

        <x-admin.page-header eyebrow="Publikasi" :title="($isEdit ? 'Ubah' : 'Tambah').' '.$label" :description="$isNews ? 'Lengkapi informasi berita yang akan diterbitkan di portal publik.' : 'Lengkapi informasi pengumuman resmi kampus.'" />

        <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg md:p-gutter-xl">
            @csrf
            @method($method)

            <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
                <div class="lg:col-span-2">
                    <x-admin.input name="title" :label="'Judul '.strtolower($label)" :value="$post->title" required />
                </div>
                <x-admin.input name="slug" label="Slug URL" :value="$post->slug" hint="Kosongkan untuk membuat slug otomatis dari judul." />
                <x-admin.input name="category" label="Kategori" :value="$post->category" placeholder="Misalnya: Akademik, Prestasi" />
                <div class="lg:col-span-2">
                    <x-admin.textarea name="excerpt" label="Ringkasan" rows="3" :value="$post->excerpt" hint="Tampil sebagai ringkasan pada kartu berita." />
                </div>
                <div class="lg:col-span-2">
                    <x-admin.textarea name="body" label="Isi" rows="12" :value="$post->body" required hint="Pisahkan antar paragraf dengan baris kosong." />
                </div>
                <div class="lg:col-span-2">
                    <x-admin.input type="datetime-local" name="published_at" label="Tanggal Terbit" :value="$post->published_at?->format('Y-m-d\TH:i')" hint="Kosongkan untuk menyimpan sebagai draf. Tanggal di masa depan akan berstatus terjadwal." />
                </div>
                <x-admin.image-field label="Gambar Utama" :current="$isEdit ? $post->imageUrl() : null" />
                <x-admin.input name="image_alt" label="Teks Alternatif Gambar" :value="$post->image_alt" />
                @if ($isNews)
                    <div class="lg:col-span-2">
                        <x-admin.checkbox name="is_featured" label="Jadikan berita utama" :checked="$post->is_featured" hint="Berita utama tampil paling atas pada halaman daftar berita." />
                    </div>
                @else
                    <input type="hidden" name="is_featured" value="0">
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                <x-public.button variant="primary" type="submit" size="sm" icon="save">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan '.$label }}</x-public.button>
                <x-public.button variant="tertiary" size="sm" :href="route($routePrefix.'.index')" icon="arrow_back">Batal</x-public.button>
            </div>
        </form>
    </div>
@endsection
