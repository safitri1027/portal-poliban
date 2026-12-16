@extends('layouts.auth')

@section('title', 'Masuk — Portal POLIBAN')

@section('content')
    <div class="mb-gutter-lg">
        <span class="font-mono text-mono-sm uppercase tracking-wider text-light-secondary">Panel Administrasi</span>
        <h1 class="mt-2 font-headline text-headline-lg-mobile text-light-primary text-balance md:text-headline-lg">
            Masuk ke Panel Admin
        </h1>
        <p class="mt-gutter-sm font-body text-body-md text-light-on-surface-variant text-pretty">
            Gunakan akun Admin atau Editor yang terdaftar untuk mengelola konten Portal POLIBAN.
        </p>
    </div>

    @if (session('status'))
        <div class="mb-gutter-md rounded border border-success/30 bg-success/10 p-gutter-md" role="status">
            <p class="font-body text-body-md text-success">{{ session('status') }}</p>
        </div>
    @endif

    @if ($throttleMessage ?? null)
        <div class="mb-gutter-md flex items-start gap-gutter-sm rounded border border-light-error/30 bg-light-error/10 p-gutter-md" role="alert">
            <span class="material-symbols-outlined mt-0.5 shrink-0 text-title-lg text-light-error" aria-hidden="true">timer</span>
            <p class="font-body text-body-md text-light-error">{{ $throttleMessage }}</p>
        </div>
    @elseif (isset($errors) && $errors->any())
        <div class="mb-gutter-md flex items-start gap-gutter-sm rounded border border-light-error/30 bg-light-error/10 p-gutter-md" role="alert">
            <span class="material-symbols-outlined mt-0.5 shrink-0 text-title-lg text-light-error" aria-hidden="true">error</span>
            <div class="flex flex-col gap-1">
                @foreach ($errors->all() as $error)
                    <p class="font-body text-body-md text-light-error">{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-gutter-md">
        @csrf

        <div>
            <label for="email" class="block font-label text-label-sm text-light-on-surface">Email</label>
            <div class="relative mt-gutter-xs">
                <span class="material-symbols-outlined pointer-events-none absolute left-gutter-md top-1/2 -translate-y-1/2 text-title-lg text-light-outline" aria-hidden="true">mail</span>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    required
                    autofocus
                    placeholder="nama@poliban.ac.id"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                    class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest py-3 pl-12 pr-gutter-md font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20 @error('email') border-light-error @enderror"
                >
            </div>
            @error('email')
                <p id="email-error" class="mt-gutter-xs font-body text-body-md text-light-error">{{ $message }}</p>
            @enderror
        </div>

        <div x-data="{ showPassword: false }">
            <label for="password" class="block font-label text-label-sm text-light-on-surface">Kata Sandi</label>
            <div class="relative mt-gutter-xs">
                <span class="material-symbols-outlined pointer-events-none absolute left-gutter-md top-1/2 -translate-y-1/2 text-title-lg text-light-outline" aria-hidden="true">lock</span>
                <input
                    id="password"
                    name="password"
                    :type="showPassword ? 'text' : 'password'"
                    type="password"
                    autocomplete="current-password"
                    required
                    placeholder="Masukkan kata sandi"
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                    class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest py-3 pl-12 pr-12 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20 @error('password') border-light-error @enderror"
                >
                <button
                    type="button"
                    class="absolute right-2 top-1/2 inline-flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container hover:text-light-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary"
                    @click="showPassword = !showPassword"
                    :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                    :aria-pressed="showPassword.toString()"
                    aria-label="Tampilkan kata sandi"
                    aria-pressed="false"
                >
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="showPassword ? 'visibility_off' : 'visibility'">visibility</span>
                </button>
            </div>
            @error('password')
                <p id="password-error" class="mt-gutter-xs font-body text-body-md text-light-error">{{ $message }}</p>
            @enderror
        </div>

        <label for="remember" class="flex w-fit cursor-pointer items-center gap-gutter-sm">
            <input
                id="remember"
                name="remember"
                type="checkbox"
                value="1"
                @checked(old('remember'))
                class="h-4 w-4 rounded border-light-outline-variant text-light-primary accent-light-primary focus:ring-2 focus:ring-light-primary/20"
            >
            <span class="font-body text-body-md text-light-on-surface-variant">Ingat saya di perangkat ini</span>
        </label>

        <x-public.button type="submit" variant="primary" icon="login" class="mt-gutter-sm w-full">
            Masuk
        </x-public.button>
    </form>

    <p class="mt-gutter-lg font-body text-body-md text-light-on-surface-variant text-pretty">
        Tidak tersedia pendaftaran publik. Akun Admin dan Editor dikelola oleh Administrator institusi.
    </p>
@endsection
