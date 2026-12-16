@extends('layouts.admin')

@section('title', ($event->exists ? 'Ubah' : 'Tambah').' Agenda — Panel Admin POLIBAN')

@section('content')
    @php
        $isEdit = $event->exists;
        $categories = \App\Models\Event::categoryLabels();
    @endphp
    <div class="flex flex-col gap-gutter-lg">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Agenda Kegiatan', 'url' => route('admin.events.index')],
            ['label' => $isEdit ? 'Ubah' : 'Tambah'],
        ]" />

        <x-admin.page-header eyebrow="Konten Portal" :title="($isEdit ? 'Ubah' : 'Tambah').' Agenda Kegiatan'" />

        <form method="POST" action="{{ $action }}" class="flex flex-col gap-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg md:p-gutter-xl">
            @csrf
            @method($method)

            <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
                <div class="lg:col-span-2">
                    <x-admin.input name="title" label="Judul Agenda" :value="$event->title" required />
                </div>
                <x-admin.input name="slug" label="Slug URL" :value="$event->slug" hint="Kosongkan untuk membuat slug otomatis dari judul." />
                <x-admin.select name="category" label="Kategori" :options="$categories" :selected="$event->category" required />
                <x-admin.input type="date" name="event_date" label="Tanggal Kegiatan" :value="$event->event_date?->format('Y-m-d')" required />
                <x-admin.input name="location" label="Lokasi" :value="$event->location" required />
                <x-admin.input type="time" name="start_time" label="Waktu Mulai" :value="$event->start_time ? substr($event->start_time, 0, 5) : null" />
                <x-admin.input type="time" name="end_time" label="Waktu Selesai" :value="$event->end_time ? substr($event->end_time, 0, 5) : null" hint="Harus setelah waktu mulai." />
                <div class="lg:col-span-2">
                    <x-admin.textarea name="description" label="Deskripsi" rows="5" :value="$event->description" required />
                </div>
                <x-admin.input name="cta_label" label="Label Tombol" :value="$event->cta_label" placeholder="mis. Daftar Seminar" />
                <x-admin.input name="cta_url" label="URL Tombol" :value="$event->cta_url" placeholder="https://... atau /halaman" hint="Kosongkan untuk mengarah ke email humas." />
                <div class="lg:col-span-2">
                    <x-admin.checkbox name="is_published" label="Terbitkan agenda" :checked="$event->is_published" hint="Hanya agenda terbit yang tampil di halaman Agenda dan beranda." />
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                <x-public.button variant="primary" type="submit" size="sm" icon="save">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Agenda' }}</x-public.button>
                <x-public.button variant="tertiary" size="sm" :href="route('admin.events.index')" icon="arrow_back">Batal</x-public.button>
            </div>
        </form>
    </div>
@endsection
