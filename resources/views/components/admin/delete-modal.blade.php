@props(['title', 'description', 'confirmLabel' => 'Hapus'])

<div
    x-show="modalOpen"
    x-cloak
    x-transition.opacity.duration.150ms
    role="dialog"
    aria-modal="true"
    aria-labelledby="delete-modal-title"
    aria-describedby="delete-modal-desc"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50"
>
    <div
        class="w-full max-w-md rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 space-y-5"
        x-on:click.outside="modalOpen = false"
    >
        <div class="flex items-start gap-3.5">
            <span class="w-10 h-10 rounded-full bg-error-container text-error flex items-center justify-center shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined text-[22px]">warning</span>
            </span>
            <div class="space-y-1.5">
                <h2 id="delete-modal-title" class="font-headline text-headline-sm text-primary">{{ $title }}</h2>
                <p id="delete-modal-desc" class="text-body-md text-on-surface-muted">{{ $description }}</p>
            </div>
        </div>

        <form
            method="POST"
            x-bind:action="deleteAction"
            x-on:submit="if (! deleteAction) $event.preventDefault()"
            class="flex items-center justify-end gap-3 pt-2"
        >
            @csrf
            @method('DELETE')
            <button
                type="button"
                x-on:click="modalOpen = false"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-surface-card text-primary border border-slate-300 hover:bg-surface-subtle focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                Batal
            </button>
            <button
                type="submit"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-error text-white hover:bg-error-hover focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                {{ $confirmLabel }}
            </button>
        </form>
    </div>
</div>
