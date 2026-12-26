@extends('layouts.app')

@section('title', 'Fasilitas — Universitas Jarak Jauh')

@section('content')
    <x-page-header
        badge="Fasilitas Kampus"
        title="Fasilitas"
        description="Sarana dan layanan pendukung pembelajaran daring untuk mahasiswa Universitas Jarak Jauh."
    />

    <section aria-label="Daftar Fasilitas Aktif" class="py-12 md:py-16">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            @if (count($facilities) > 0)
                <div id="fasilitas-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 items-stretch">
                    @foreach ($facilities as $facility)
                        <article class="h-full rounded-card bg-surface-card border border-outline-subtle card-shadow overflow-hidden flex flex-col">
                            @if ($facility['image'])
                                <div class="aspect-video w-full overflow-hidden bg-primary-container">
                                    <img
                                        src="{{ $facility->image_url }}"
                                        alt="Ilustrasi {{ $facility['name'] }}"
                                        class="w-full h-full object-cover object-center"
                                    />
                                </div>
                            @else
                                <div class="aspect-video w-full bg-primary-container network-motif-light flex items-center justify-center border-b border-outline-subtle" aria-hidden="true">
                                    <div class="w-14 h-14 rounded-card bg-surface-card/90 border border-outline-subtle flex items-center justify-center text-primary card-shadow">
                                        <span class="material-symbols-outlined text-[28px]">apartment</span>
                                    </div>
                                </div>
                            @endif
                            <div class="p-6 flex-1 flex flex-col justify-between gap-5">
                                <div class="space-y-2.5">
                                    <div class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-primary-container text-primary font-label text-label-sm tabular-nums">
                                        {{ $loop->iteration }}
                                    </div>
                                    <h2 class="font-headline text-headline-sm text-primary text-balance">
                                        {{ $facility['name'] }}
                                    </h2>
                                    <p class="text-body-sm text-on-surface-muted text-pretty">
                                        {{ $facility['description'] }}
                                    </p>
                                </div>
                                <footer class="pt-3 border-t border-outline-subtle">
                                    <a
                                        href="{{ route('fasilitas.show', $facility['slug']) }}"
                                        class="inline-flex items-center gap-1.5 min-h-[44px] px-1 font-label text-label-lg text-secondary hover:underline underline-offset-4 focus-ring rounded-control"
                                    >
                                        <span>Lihat Detail</span>
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                                    </a>
                                </footer>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <x-empty-state icon="apartment" title="Belum ada fasilitas yang ditampilkan." />
            @endif
        </div>
    </section>
@endsection
