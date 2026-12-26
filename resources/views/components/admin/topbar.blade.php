<header class="sticky top-0 z-20 h-16 bg-surface-card border-b border-outline-subtle px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
        <button
            type="button"
            x-on:click="sidebarOpen = true"
            aria-label="Buka menu admin"
            aria-controls="admin-sidebar"
            x-bind:aria-expanded="sidebarOpen.toString()"
            aria-expanded="false"
            class="lg:hidden inline-flex items-center justify-center w-[44px] h-[44px] rounded-control border border-outline-subtle text-primary hover:bg-surface-subtle focus-ring shrink-0"
        >
            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span>
        </button>
        <span class="hidden sm:inline lg:hidden font-headline text-label-lg text-primary truncate">Panel Admin UJJ</span>
    </div>

    <div class="flex items-center gap-2 sm:gap-3 ml-auto shrink-0">
        <div class="hidden md:inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-surface-subtle text-primary font-label text-label-md">
            <span class="material-symbols-outlined text-[18px] text-secondary" aria-hidden="true">account_circle</span>
            <span>Admin UJJ</span>
        </div>
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button
                type="submit"
                class="inline-flex items-center gap-1.5 min-h-[44px] px-4 rounded-control border border-slate-300 bg-surface-card text-primary hover:bg-error-container hover:text-error hover:border-error/30 focus-ring font-label text-label-md transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</header>
