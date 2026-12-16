@extends('layouts.admin')

@section('title', ($user->exists ? 'Ubah' : 'Tambah').' Pengguna — Panel Admin POLIBAN')

@section('content')
    @php
        $isEdit = $user->exists;
        $isSelf = $isEdit && $user->is(auth()->user());
        $roles = [
            \App\Models\User::ROLE_ADMIN => 'Admin',
            \App\Models\User::ROLE_EDITOR => 'Editor',
        ];
    @endphp
    <div class="flex flex-col gap-gutter-lg">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Manajemen Pengguna', 'url' => route('admin.users.index')],
            ['label' => $isEdit ? 'Ubah' : 'Tambah'],
        ]" />

        <x-admin.page-header eyebrow="Khusus Admin" :title="($isEdit ? 'Ubah' : 'Tambah').' Pengguna'" />

        <form method="POST" action="{{ $action }}" class="flex flex-col gap-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg md:p-gutter-xl">
            @csrf
            @method($method)

            <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-2">
                <x-admin.input name="name" label="Nama" :value="$user->name" required />
                <x-admin.input type="email" name="email" label="Email" :value="$user->email" required />
                <x-admin.select name="role" label="Role" :options="$roles" :selected="$user->role" :required="! $isSelf" :disabled="$isSelf" hint="Role Admin dapat mengakses seluruh modul, role Editor hanya berita dan pengumuman." />
                @if ($isSelf)
                    <input type="hidden" name="role" value="{{ $user->role }}">
                @endif
                <div class="flex items-start gap-gutter-md">
                    <div class="flex-1">
                        <x-admin.input type="password" name="password" :label="$isEdit ? 'Kata Sandi Baru' : 'Kata Sandi'" :required="! $isEdit" :hint="$isEdit ? 'Kosongkan bila tidak ingin mengganti kata sandi.' : 'Minimal 8 karakter.'" autocomplete="new-password" />
                    </div>
                </div>
                <div class="flex-1">
                    <x-admin.input type="password" name="password_confirmation" label="Konfirmasi Kata Sandi" :required="! $isEdit" autocomplete="new-password" />
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                <x-public.button variant="primary" type="submit" size="sm" icon="save">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</x-public.button>
                <x-public.button variant="tertiary" size="sm" :href="route('admin.users.index')" icon="arrow_back">Batal</x-public.button>
            </div>
        </form>
    </div>
@endsection
