@extends('layouts.app')

@section('title', 'Beranda — Universitas Jarak Jauh')

@section('content')
    <section
        aria-label="Sorotan Utama Kampus"
        x-data="{
            active: 0,
            total: {{ count($heroSlides) }},
            next() { if (this.total > 0) { this.active = (this.active + 1) % this.total } },
            prev() { if (this.total > 0) { this.active = (this.active - 1 + this.total) % this.total } }
        }"
        class="relative w-full min-h-[540px] md:min-h-[640px] bg-primary text-on-primary overflow-hidden flex items-center"
    >
        @if (count($heroSlides) > 0)
            @foreach ($heroSlides as $slide)
                <div x-show="active === {{ $loop->index }}" x-cloak x-transition.opacity.duration.220ms class="absolute inset-0">
                    <img
                        src="{{ $slide->image_url }}"
                        alt="{{ $slide['title'] }}"
                        class="w-full h-full object-cover object-center"
                    />
                    <div class="absolute inset-0 bg-primary/80 network-motif" aria-hidden="true"></div>
                </div>
            @endforeach

            <div class="relative z-10 max-w-[1280px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
                <div class="max-w-2xl space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-accent text-on-accent font-label text-label-sm">
                        <span class="w-2 h-2 rounded-full bg-primary" aria-hidden="true"></span>
                        <span>Kampus Daring Terpercaya</span>
                    </div>

                    @foreach ($heroSlides as $slide)
                        <div x-show="active === {{ $loop->index }}" x-cloak class="space-y-5">
                            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-primary text-balance">
                                {{ $slide['title'] }}
                            </h1>
                            @if ($slide['subtitle'])
                                <p class="text-body-lg text-slate-200 max-w-xl text-pretty">
                                    {{ $slide['subtitle'] }}
                                </p>
                            @endif
                            @if ($slide['cta_label'] && $slide['cta_url'])
                                <div class="pt-2">
                                    <a
                                        href="{{ $slide['cta_url'] }}"
                                        class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-3 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring-light font-label text-label-lg transition-colors duration-state-change"
                                    >
                                        <span>{{ $slide['cta_label'] }}</span>
                                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if (count($heroSlides) > 1)
                    <div class="mt-12 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-2.5" role="tablist" aria-label="Pilih slide sorotan">
                            @foreach ($heroSlides as $slide)
                                <button
                                    type="button"
                                    role="tab"
                                    x-bind:aria-selected="active === {{ $loop->index }} ? 'true' : 'false'"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                    aria-label="Slide {{ $loop->iteration }}: {{ $slide['title'] }}"
                                    x-on:click="active = {{ $loop->index }}"
                                    class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-control focus-ring-light"
                                >
                                    <span
                                        x-bind:class="active === {{ $loop->index }}
                                            ? 'block w-8 h-2.5 rounded-full bg-accent transition-all duration-state-change'
                                            : 'block w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-white/70 transition-all duration-state-change'"
                                    ></span>
                                </button>
                            @endforeach
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                aria-label="Slide sebelumnya"
                                x-on:click="prev()"
                                class="inline-flex items-center justify-center w-[44px] h-[44px] rounded-control bg-white/10 border border-white/20 text-on-primary hover:bg-white/20 focus-ring-light transition-colors duration-state-change"
                            >
                                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">chevron_left</span>
                            </button>
                            <button
                                type="button"
                                aria-label="Slide berikutnya"
                                x-on:click="next()"
                                class="inline-flex items-center justify-center w-[44px] h-[44px] rounded-control bg-white/10 border border-white/20 text-on-primary hover:bg-white/20 focus-ring-light transition-colors duration-state-change"
                            >
                                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">chevron_right</span>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        @else
            <div class="relative z-10 max-w-[1280px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
                <div class="max-w-xl rounded-card bg-white/10 border border-white/20 p-8 text-center mx-auto">
                    <p class="font-headline text-headline-sm text-on-primary">Informasi utama akan segera hadir.</p>
                </div>
            </div>
        @endif
    </section>

    <section aria-labelledby="judul-testimoni" class="py-16 md:py-24 bg-surface network-motif-light">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="max-w-2xl space-y-3">
                <h2 id="judul-testimoni" class="font-headline text-headline-lg-mobile md:text-headline-lg text-primary text-balance">
                    Kata Mereka yang Telah Belajar Bersama Kami
                </h2>
                <p class="text-body-md text-on-surface-muted text-pretty">
                    Pengalaman nyata mahasiswa dan alumni dalam menjalani pendidikan tinggi jarak jauh yang fleksibel dan terstruktur.
                </p>
            </div>

            @if (count($testimonials) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">
                    @foreach ($testimonials as $testimonial)
                        <article class="h-full rounded-card bg-surface-card border border-outline-subtle p-8 card-shadow flex flex-col justify-between gap-6">
                            <div class="space-y-4">
                                <span class="inline-flex w-10 h-10 rounded-control bg-primary-container text-primary items-center justify-center" aria-hidden="true">
                                    <span class="material-symbols-outlined text-[22px]">format_quote</span>
                                </span>
                                <blockquote class="text-body-lg text-on-surface text-pretty">
                                    “{{ $testimonial['quote'] }}”
                                </blockquote>
                            </div>
                            <footer class="pt-4 border-t border-outline-subtle flex items-center gap-4">
                                @if ($testimonial['photo'])
                                    <img
                                        src="{{ $testimonial->photo_url }}"
                                        alt="Foto {{ $testimonial['name'] }}"
                                        class="w-12 h-12 rounded-full object-cover border border-outline-subtle shrink-0"
                                    />
                                @else
                                    <span class="w-12 h-12 rounded-full bg-primary-container text-primary font-headline text-headline-sm flex items-center justify-center shrink-0" aria-hidden="true">
                                        {{ mb_substr($testimonial['name'], 0, 1) }}
                                    </span>
                                @endif
                                <div>
                                    <div class="font-headline text-headline-sm text-primary">{{ $testimonial['name'] }}</div>
                                    @if ($testimonial['role_affiliation'])
                                        <div class="text-body-sm text-on-surface-muted">{{ $testimonial['role_affiliation'] }}</div>
                                    @endif
                                </div>
                            </footer>
                        </article>
                    @endforeach
                </div>
            @else
                <x-empty-state icon="format_quote" title="Belum ada testimoni untuk ditampilkan." />
            @endif
        </div>
    </section>
@endsection
