@php
    $groups = [];

    foreach ($siteLinks as $link) {
        $groupName = $link['group_name'] ?: 'Tautan Lainnya';
        $groups[$groupName][] = $link;
    }
@endphp

<footer class="bg-primary text-on-primary network-motif">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-white/15">
            <div class="md:col-span-5 space-y-3">
                <div class="inline-flex items-center gap-3">
                    <span class="w-9 h-9 rounded-control bg-white/10 text-on-primary flex items-center justify-center shrink-0" aria-hidden="true">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="6" cy="7" r="2.2" fill="#F59E0B" stroke="none" />
                            <circle cx="18" cy="7" r="2.2" fill="currentColor" stroke="none" />
                            <circle cx="12" cy="18" r="2.2" fill="currentColor" stroke="none" />
                            <path d="M7.8 8.3L11 16M16.2 8.3L13 16M8.2 7h7.6" stroke-linecap="round" />
                        </svg>
                    </span>
                    <span class="font-headline text-headline-sm text-on-primary">Universitas Jarak Jauh</span>
                </div>
                <p class="text-body-sm text-slate-300 max-w-sm text-pretty">
                    Portal informasi resmi kampus daring Universitas Jarak Jauh yang menyediakan akses pendidikan tinggi terpercaya dan mudah dijangkau dari seluruh Indonesia.
                </p>
            </div>

            <div class="md:col-span-3 space-y-3">
                <h3 class="font-label text-label-md text-on-primary">Navigasi</h3>
                <ul class="space-y-1 text-body-sm text-slate-200">
                    <li><a href="{{ route('berita.index') }}" class="inline-flex items-center min-h-[44px] hover:text-white hover:underline underline-offset-4 focus-ring-light rounded-sm">Berita</a></li>
                    <li><a href="{{ route('program-studi.index') }}" class="inline-flex items-center min-h-[44px] hover:text-white hover:underline underline-offset-4 focus-ring-light rounded-sm">Program Studi</a></li>
                    <li><a href="{{ route('fasilitas.index') }}" class="inline-flex items-center min-h-[44px] hover:text-white hover:underline underline-offset-4 focus-ring-light rounded-sm">Fasilitas</a></li>
                    <li><a href="{{ route('bantuan.index') }}" class="inline-flex items-center min-h-[44px] hover:text-white hover:underline underline-offset-4 focus-ring-light rounded-sm">Pusat Bantuan</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 grid grid-cols-1 sm:grid-cols-2 gap-6">
                @foreach ($groups as $groupName => $links)
                    <div class="space-y-3">
                        <h3 class="font-label text-label-md text-on-primary">{{ $groupName }}</h3>
                        <ul class="space-y-1 text-body-sm text-slate-200">
                            @foreach ($links as $link)
                                <li>
                                    <a href="{{ $link['url'] }}" class="inline-flex items-center min-h-[44px] hover:text-white hover:underline underline-offset-4 focus-ring-light rounded-sm">
                                        {{ $link['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="pt-6 flex flex-wrap items-center justify-between gap-4 text-caption text-slate-300">
            <span>© {{ date('Y') }} Universitas Jarak Jauh</span>
            <span>Portal Informasi Kampus Daring</span>
        </div>
    </div>
</footer>
