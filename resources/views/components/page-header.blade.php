@props(['badge', 'title', 'description' => null])

<section class="bg-surface-card border-b border-outline-subtle py-12 md:py-16 network-motif-light">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-accent text-on-accent font-label text-label-sm">
            <span class="w-1.5 h-1.5 rounded-full bg-primary" aria-hidden="true"></span>
            <span>{{ $badge }}</span>
        </div>
        <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-primary text-balance">{{ $title }}</h1>
        @if ($description)
            <p class="text-body-lg text-on-surface-muted max-w-2xl text-pretty">{{ $description }}</p>
        @endif
    </div>
</section>
