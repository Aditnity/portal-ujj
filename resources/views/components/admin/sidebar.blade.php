@php
    $navItems = [
        ['label' => 'Dasbor', 'route' => 'admin.dashboard', 'icon' => 'dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Berita', 'route' => 'admin.berita.index', 'icon' => 'newspaper', 'active' => request()->routeIs('admin.berita.*')],
        ['label' => 'Halaman', 'route' => 'admin.halaman.index', 'icon' => 'description', 'active' => request()->routeIs('admin.halaman.*')],
        ['label' => 'Program Studi', 'route' => 'admin.program-studi.index', 'icon' => 'school', 'active' => request()->routeIs('admin.program-studi.*')],
        ['label' => 'Fasilitas', 'route' => 'admin.fasilitas.index', 'icon' => 'apartment', 'active' => request()->routeIs('admin.fasilitas.*')],
        ['label' => 'Hero Slide', 'route' => 'admin.hero-slide.index', 'icon' => 'view_carousel', 'active' => request()->routeIs('admin.hero-slide.*')],
        ['label' => 'Testimoni', 'route' => 'admin.testimoni.index', 'icon' => 'format_quote', 'active' => request()->routeIs('admin.testimoni.*')],
        ['label' => 'Tautan Situs', 'route' => 'admin.site-link.index', 'icon' => 'link', 'active' => request()->routeIs('admin.site-link.*')],
        ['label' => 'Kategori FAQ', 'route' => 'admin.kategori-faq.index', 'icon' => 'folder', 'active' => request()->routeIs('admin.kategori-faq.*')],
        ['label' => 'FAQ', 'route' => 'admin.faq.index', 'icon' => 'help', 'active' => request()->routeIs('admin.faq.*')],
    ];
@endphp

<!-- Backdrop Drawer Mobile -->
<div
    x-show="sidebarOpen"
    x-cloak
    x-on:click="sidebarOpen = false"
    class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"
    aria-hidden="true"
></div>

<!-- Sidebar Biru Tua (Desktop Tetap, Mobile Drawer) -->
<aside
    id="admin-sidebar"
    aria-label="Navigasi Panel Admin"
    x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-40 w-64 bg-primary text-on-primary flex flex-col min-h-screen lg:translate-x-0 lg:static transition-transform duration-surface-enter shrink-0"
>
    <div class="px-5 h-16 flex items-center justify-between border-b border-white/15">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2.5 min-h-[44px] rounded-control focus-ring-light">
            <span class="w-8 h-8 rounded-control bg-white/10 text-on-primary flex items-center justify-center shrink-0" aria-hidden="true">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="6" cy="7" r="2.2" fill="#F59E0B" stroke="none" />
                    <circle cx="18" cy="7" r="2.2" fill="currentColor" stroke="none" />
                    <circle cx="12" cy="18" r="2.2" fill="currentColor" stroke="none" />
                    <path d="M7.8 8.3L11 16M16.2 8.3L13 16M8.2 7h7.6" stroke-linecap="round" />
                </svg>
            </span>
            <span class="font-headline text-label-lg text-on-primary">Panel Admin UJJ</span>
        </a>
        <button
            type="button"
            x-on:click="sidebarOpen = false"
            aria-label="Tutup menu admin"
            class="lg:hidden inline-flex items-center justify-center w-[44px] h-[44px] rounded-control text-slate-200 hover:bg-white/10 focus-ring-light"
        >
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span>
        </button>
    </div>

    <nav class="flex-1 p-4 space-y-1 overflow-y-auto font-label text-label-md">
        @foreach ($navItems as $item)
            <a
                href="{{ route($item['route']) }}"
                @if ($item['active']) aria-current="page" @endif
                x-on:click="sidebarOpen = false"
                class="flex items-center justify-between min-h-[44px] px-3.5 rounded-control transition-colors duration-state-change focus-ring-light {{ $item['active'] ? 'bg-secondary text-on-secondary' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}"
            >
                <span class="inline-flex items-center gap-3">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </span>
                @if ($item['active'])
                    <span class="w-2 h-2 rounded-full bg-accent" aria-hidden="true"></span>
                @endif
            </a>
        @endforeach
    </nav>
</aside>
