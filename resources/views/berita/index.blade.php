@extends('layouts.app')

@section('title', 'Berita — Universitas Jarak Jauh')

@section('content')
    <x-page-header
        badge="Kabar Kampus"
        title="Berita"
        description="Informasi dan kabar terbaru dari Universitas Jarak Jauh."
    />

    <section aria-label="Daftar Berita Terbit" class="py-12 md:py-16">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            @if (count($posts) > 0)
                <div id="berita-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 items-stretch">
                    @foreach ($posts as $post)
                        @php
                            $tanggal = \Carbon\Carbon::parse($post['published_at'])->locale('id')->translatedFormat('j F Y');
                            $tanggalIso = \Carbon\Carbon::parse($post['published_at'])->toDateString();
                        @endphp
                        <a
                            href="{{ route('berita.show', $post['slug']) }}"
                            class="group h-full rounded-card bg-surface-card border border-outline-subtle card-shadow overflow-hidden flex flex-col hover:border-secondary/60 focus-ring transition-colors duration-state-change"
                        >
                            @if ($post['cover_image'])
                                <div class="aspect-video w-full overflow-hidden bg-primary-container">
                                    <img
                                        src="{{ $post->cover_image_url }}"
                                        alt="{{ $post['title'] }}"
                                        class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-surface-enter"
                                    />
                                </div>
                            @else
                                <div class="aspect-video w-full bg-primary-container network-motif-light flex items-center justify-center border-b border-outline-subtle" aria-hidden="true">
                                    <div class="w-14 h-14 rounded-card bg-surface-card/90 border border-outline-subtle flex items-center justify-center text-primary card-shadow">
                                        <span class="material-symbols-outlined text-[28px]">article</span>
                                    </div>
                                </div>
                            @endif
                            <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                                <div class="space-y-2.5">
                                    <time datetime="{{ $tanggalIso }}" class="block font-label text-label-sm text-secondary">
                                        {{ $tanggal }}
                                    </time>
                                    <h2 class="font-headline text-headline-sm text-primary group-hover:text-secondary transition-colors duration-state-change text-balance">
                                        {{ $post['title'] }}
                                    </h2>
                                    @if ($post['excerpt'])
                                        <p class="text-body-sm text-on-surface-muted text-pretty">
                                            {{ $post['excerpt'] }}
                                        </p>
                                    @endif
                                </div>
                                <div class="pt-3 border-t border-outline-subtle inline-flex items-center gap-1.5 font-label text-label-md text-secondary">
                                    <span>Baca selengkapnya</span>
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <x-empty-state
                    icon="newspaper"
                    title="Belum ada berita yang diterbitkan."
                    description="Kabar terbaru dari universitas akan tampil di halaman ini."
                />
            @endif
        </div>
    </section>
@endsection
