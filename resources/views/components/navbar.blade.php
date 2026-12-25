@php
    $navItems = [
        ['label' => 'Berita', 'route' => 'berita.index', 'active' => request()->routeIs('berita.*')],
        ['label' => 'Program Studi', 'route' => 'program-studi.index', 'active' => request()->routeIs('program-studi.*')],
        ['label' => 'Fasilitas', 'route' => 'fasilitas.index', 'active' => request()->routeIs('fasilitas.*')],
        ['label' => 'Pusat Bantuan', 'route' => 'bantuan.index', 'active' => request()->routeIs('bantuan.*')],
    ];
@endphp

<header x-data="{ mobileOpen: false }" class="sticky top-0 z-30 bg-surface-card border-b border-outline-subtle">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 h-16 md:h-20 flex items-center justify-between gap-4">
        <a href="{{ route('beranda') }}" class="inline-flex items-center gap-3 min-h-[44px] rounded-control focus-ring">
            <span class="w-9 h-9 rounded-control bg-primary text-on-primary flex items-center justify-center shrink-0" aria-hidden="true">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="6" cy="7" r="2.2" fill="#F59E0B" stroke="none" />
                    <circle cx="18" cy="7" r="2.2" fill="currentColor" stroke="none" />
                    <circle cx="12" cy="18" r="2.2" fill="currentColor" stroke="none" />
                    <path d="M7.8 8.3L11 16M16.2 8.3L13 16M8.2 7h7.6" stroke-linecap="round" />
                </svg>
            </span>
            <span class="font-headline text-headline-sm text-primary">Universitas Jarak Jauh</span>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-2">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="inline-flex items-center min-h-[44px] px-4 rounded-control font-label text-label-lg focus-ring transition-colors duration-state-change {{ $item['active'] ? 'text-secondary bg-secondary-container/60' : 'text-on-surface hover:bg-surface-subtle hover:text-primary' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <button
            type="button"
            x-on:click="mobileOpen = !mobileOpen"
            x-bind:aria-expanded="mobileOpen.toString()"
            aria-controls="mobile-nav"
            x-bind:aria-label="mobileOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
            aria-label="Buka menu navigasi"
            class="md:hidden inline-flex items-center justify-center w-[44px] h-[44px] rounded-control border border-outline-subtle text-primary hover:bg-surface-subtle focus-ring transition-colors duration-state-change"
        >
            <span class="material-symbols-outlined text-[24px]" aria-hidden="true" x-text="mobileOpen ? 'close' : 'menu'">menu</span>
        </button>
    </div>

    <nav id="mobile-nav" x-show="mobileOpen" x-cloak aria-label="Navigasi Mobile" class="md:hidden border-t border-outline-subtle bg-surface-card px-4 py-3 space-y-1">
        @foreach ($navItems as $item)
            <a
                href="{{ route($item['route']) }}"
                @if ($item['active']) aria-current="page" @endif
                class="flex items-center min-h-[44px] px-3.5 rounded-control font-label text-label-lg focus-ring {{ $item['active'] ? 'text-secondary bg-secondary-container/60' : 'text-on-surface hover:bg-surface-subtle hover:text-primary' }}"
            >
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>
</header>
