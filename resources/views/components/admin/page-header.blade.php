@props(['title', 'description' => null, 'backHref' => null, 'backLabel' => null])

<div class="space-y-4">
    @if ($backHref)
        <a
            href="{{ $backHref }}"
            class="inline-flex items-center gap-1.5 min-h-[44px] rounded-control font-label text-label-md text-secondary hover:underline underline-offset-4 focus-ring"
        >
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
            <span>{{ $backLabel }}</span>
        </a>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="space-y-1.5 min-w-0">
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-primary text-balance">{{ $title }}</h1>
            @if ($description)
                <p class="text-body-md text-on-surface-muted text-pretty">{{ $description }}</p>
            @endif
        </div>

        @if ($slot->isNotEmpty())
            <div class="shrink-0">
                {{ $slot }}
            </div>
        @endif
    </div>
</div>
