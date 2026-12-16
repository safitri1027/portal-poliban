@props([
    'action',
    'label' => 'Hapus',
    'confirm' => 'Yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
])

<form method="POST" action="{{ $action }}" onsubmit="return confirm('{{ $confirm }}')" class="inline">
    @csrf
    @method('DELETE')
    <button
        type="submit"
        class="inline-flex items-center gap-1 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-label text-label-sm text-light-error transition-colors duration-state-change ease-state-change hover:border-light-error hover:bg-light-error/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-error"
    >
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
        <span>{{ $label }}</span>
    </button>
</form>
