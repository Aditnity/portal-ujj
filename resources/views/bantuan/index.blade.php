@extends('layouts.app')

@section('title', 'Pusat Bantuan — Universitas Jarak Jauh')
@section('meta_description', 'Temukan jawaban atas pertanyaan Anda tentang layanan akademik dan penggunaan portal Universitas Jarak Jauh.')

@section('content')
    <x-page-header
        badge="Layanan Informasi"
        title="Pusat Bantuan"
        description="Temukan jawaban atas pertanyaan Anda tentang layanan akademik dan penggunaan portal."
    />

    <section aria-label="Pencarian dan Daftar FAQ" class="py-10 md:py-14">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 md:p-8 space-y-6">
                <form action="{{ route('bantuan.index') }}" method="get" class="space-y-2">
                    @if ($kategoriSlug !== '' && ! $kategoriTidakDikenal)
                        <input type="hidden" name="kategori" value="{{ $kategoriSlug }}" />
                    @endif
                    <label for="faq-search-input" class="block font-label text-label-md text-on-surface">
                        Cari pertanyaan atau kata kunci
                    </label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative flex-1 flex items-center">
                            <span class="material-symbols-outlined text-[20px] text-slate-500 absolute left-3.5 pointer-events-none" aria-hidden="true">search</span>
                            <input
                                id="faq-search-input"
                                name="q"
                                type="search"
                                value="{{ $kataKunci }}"
                                placeholder="Contoh: KRS, cuti akademik, atau transkrip"
                                class="min-h-[44px] w-full rounded-control border border-slate-500 bg-surface-card pl-10 pr-4 py-2.5 text-body-md text-on-surface placeholder:text-slate-500 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20"
                            />
                        </div>
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change shrink-0"
                        >
                            Cari
                        </button>
                    </div>
                </form>

                <div class="space-y-2.5 pt-2 border-t border-outline-subtle">
                    <div id="kategori-label" class="font-label text-label-md text-on-surface">
                        Kategori
                    </div>
                    @php
                        $pillBase = 'inline-flex items-center min-h-[44px] px-4 rounded-full font-label text-label-md whitespace-nowrap focus-ring transition-colors duration-state-change shrink-0';
                        $pillAktif = 'bg-secondary text-on-secondary';
                        $pillIdle = 'bg-surface-subtle text-on-surface hover:bg-primary-container';
                    @endphp
                    <div
                        role="group"
                        aria-labelledby="kategori-label"
                        class="flex items-center gap-2 overflow-x-auto md:flex-wrap pb-1"
                    >
                        <a
                            href="{{ route('bantuan.index', array_filter(['q' => $kataKunci])) }}"
                            @if ($kategoriSlug === '') aria-current="true" @endif
                            class="{{ $pillBase }} {{ $kategoriSlug === '' ? $pillAktif : $pillIdle }}"
                        >
                            Semua Kategori
                        </a>
                        @foreach ($publicCategories as $category)
                            <a
                                href="{{ route('bantuan.index', array_filter(['kategori' => $category['slug'], 'q' => $kataKunci])) }}"
                                @if ($kategoriSlug === $category['slug']) aria-current="true" @endif
                                class="{{ $pillBase }} {{ $kategoriSlug === $category['slug'] ? $pillAktif : $pillIdle }}"
                            >
                                {{ $category['name'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div id="faq-categories-container" class="space-y-10">
                @if ($kategoriTidakDikenal)
                    <x-empty-state
                        icon="category"
                        title="Kategori tidak ditemukan"
                        description="Kategori yang Anda pilih tidak tersedia."
                    >
                        <a
                            href="{{ route('bantuan.index') }}"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-md transition-colors duration-state-change"
                        >
                            Reset Filter
                        </a>
                    </x-empty-state>
                @elseif ($totalHasil === 0)
                    @if ($belumAdaFaq)
                        <x-empty-state icon="help" title="Belum ada FAQ yang tersedia." />
                    @else
                        <x-empty-state
                            icon="search_off"
                            title="FAQ tidak ditemukan"
                            description="Coba gunakan kata kunci lain atau reset filter untuk melihat semua pertanyaan."
                        >
                            <a
                                href="{{ route('bantuan.index') }}"
                                class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-md transition-colors duration-state-change"
                            >
                                Reset Filter
                            </a>
                        </x-empty-state>
                    @endif
                @else
                    @foreach ($sections as $section)
                        <section class="space-y-4">
                            <div class="space-y-1">
                                <h2 class="font-headline text-headline-md text-primary">{{ $section['category']['name'] }}</h2>
                                @if ($section['category']['description'])
                                    <p class="text-body-sm text-on-surface-muted">{{ $section['category']['description'] }}</p>
                                @endif
                            </div>

                            <div class="space-y-3">
                                @foreach ($section['faqs'] as $faq)
                                    <div x-data="{ open: false }" class="rounded-card bg-surface-card border border-outline-subtle card-shadow overflow-hidden">
                                        <h3>
                                            <button
                                                type="button"
                                                id="faq-button-{{ $faq['id'] }}"
                                                aria-controls="faq-panel-{{ $faq['id'] }}"
                                                aria-expanded="false"
                                                x-on:click="open = !open"
                                                x-bind:aria-expanded="open.toString()"
                                                class="w-full flex items-center justify-between gap-4 min-h-[44px] px-5 py-4 cursor-pointer font-headline text-headline-sm text-primary hover:bg-surface-subtle focus-ring text-left"
                                            >
                                                <span>{{ $faq['question'] }}</span>
                                                <span
                                                    class="material-symbols-outlined text-[24px] text-secondary transition-transform duration-state-change shrink-0"
                                                    x-bind:class="open ? 'rotate-180' : ''"
                                                    aria-hidden="true"
                                                >expand_more</span>
                                            </button>
                                        </h3>
                                        <div
                                            id="faq-panel-{{ $faq['id'] }}"
                                            role="region"
                                            aria-labelledby="faq-button-{{ $faq['id'] }}"
                                            x-show="open"
                                            x-cloak
                                            class="px-5 pb-5 pt-3 border-t border-outline-subtle"
                                        >
                                            <p class="text-body-md text-on-surface-muted text-pretty">{{ $faq['answer'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                @endif
            </div>
        </div>
    </section>
@endsection
