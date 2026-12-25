@props(['icon' => 'inbox', 'title', 'description' => null])

<div {{ $attributes->merge(['class' => 'max-w-lg mx-auto rounded-card bg-surface-card border border-dashed border-slate-300 p-10 text-center space-y-3']) }}>
    <div class="w-12 h-12 rounded-full bg-surface-subtle text-on-surface-muted flex items-center justify-center mx-auto">
        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">{{ $icon }}</span>
    </div>
    <h2 class="font-headline text-headline-sm text-primary">{{ $title }}</h2>
    @if ($description)
        <p class="text-body-sm text-on-surface-muted">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="pt-1">
            {{ $slot }}
        </div>
    @endif
</div>
