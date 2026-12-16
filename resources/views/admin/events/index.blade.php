@extends('layouts.admin')

@section('title', 'Agenda Kegiatan — Panel Admin POLIBAN')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Agenda Kegiatan'],
        ]" />

        <x-admin.page-header eyebrow="Konten Portal" title="Agenda Kegiatan" description="Kelola agenda seminar, workshop, lomba, dan kegiatan mahasiswa yang tampil di halaman Agenda.">
            <x-slot:actions>
                <x-public.button variant="primary" size="sm" :href="route('admin.events.create')" icon="add">Tambah Agenda</x-public.button>
            </x-slot:actions>
        </x-admin.page-header>

        <form method="GET" action="{{ route('admin.events.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
            <div class="flex flex-1 flex-col gap-1.5">
                <label for="search-q" class="font-label text-label-sm text-light-secondary">Cari agenda</label>
                <input id="search-q" type="search" name="q" value="{{ $query }}" maxlength="100" placeholder="Judul, lokasi, kategori..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
            </div>
            <div class="flex items-center gap-gutter-sm">
                <x-public.button variant="primary" type="submit" size="sm" icon="search">Cari</x-public.button>
                @if ($query !== '')
                    <a href="{{ route('admin.events.index') }}" class="inline-flex items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">Reset</a>
                @endif
            </div>
        </form>

        @if ($events->isEmpty())
            <div class="flex flex-col items-start gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
                <span class="material-symbols-outlined text-headline-lg text-light-secondary" aria-hidden="true">event</span>
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-md text-light-primary">Belum ada agenda</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Tambahkan agenda kegiatan atau ubah kata kunci pencarian.</p>
                </div>
            </div>
        @else
            <div class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-left">
                        <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
                            <tr>
                                <th scope="col" class="px-4 py-3">Judul</th>
                                <th scope="col" class="px-4 py-3">Kategori</th>
                                <th scope="col" class="px-4 py-3">Tanggal</th>
                                <th scope="col" class="px-4 py-3">Waktu</th>
                                <th scope="col" class="px-4 py-3">Lokasi</th>
                                <th scope="col" class="px-4 py-3">Status</th>
                                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant font-body text-body-md text-light-on-surface">
                            @foreach ($events as $event)
                                <tr>
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex flex-col gap-1">
                                            <span class="font-title text-title-md text-light-primary">{{ $event->title }}</span>
                                            <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ $event->slug }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <x-public.badge variant="neutral">{{ \App\Models\Event::categoryLabel($event->category) }}</x-public.badge>
                                    </td>
                                    <td class="px-4 py-3 align-top font-mono text-mono-sm tabular-nums">{{ $event->event_date?->format('d/m/Y') ?? '—' }}</td>
                                    <td class="px-4 py-3 align-top font-mono text-mono-sm tabular-nums">
                                        {{ $event->start_time ? substr($event->start_time, 0, 5) : '—' }}{{ $event->end_time ? '–'.substr($event->end_time, 0, 5) : '' }}
                                    </td>
                                    <td class="px-4 py-3 align-top">{{ $event->location }}</td>
                                    <td class="px-4 py-3 align-top">
                                        <x-public.badge :variant="$event->is_published ? 'success' : 'neutral'">{{ $event->is_published ? 'Terbit' : 'Draf' }}</x-public.badge>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex items-center justify-end gap-gutter-sm">
                                            <a href="{{ route('admin.events.edit', $event) }}" class="inline-flex items-center gap-1 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-label text-label-sm text-light-primary hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                                <span>Ubah</span>
                                            </a>
                                            <x-admin.delete-button :action="route('admin.events.destroy', $event)" />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <x-public.pagination :paginator="$events" label="agenda" />
        @endif
    </div>
@endsection
