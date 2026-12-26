@extends('layouts.app')

@php
    $tanggal = \Carbon\Carbon::parse($post['published_at'])->locale('id')->translatedFormat('j F Y');
    $tanggalIso = \Carbon\Carbon::parse($post['published_at'])->toDateString();
    $paragraf = preg_split('/\R{2,}/', trim($post['body']));
@endphp

@section('title', $post['title'].' — Universitas Jarak Jauh')
@if ($post['excerpt'])
    @section('meta_description', $post['excerpt'])
@endif

@section('content')
    <div class="py-10 md:py-16 network-motif-light">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div>
                <a
                    href="{{ route('berita.index') }}"
                    class="inline-flex items-center gap-2 min-h-[44px] px-3 -ml-3 rounded-control font-label text-label-lg text-secondary hover:bg-secondary-container/40 focus-ring transition-colors duration-state-change"
                >
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Berita</span>
                </a>
            </div>

            <article class="rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 sm:p-10 space-y-8">
                <header class="space-y-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="px-3 py-1 rounded-full bg-accent text-on-accent font-label text-label-sm">
                            Berita Kampus
                        </span>
                        <time datetime="{{ $tanggalIso }}" class="font-label text-label-md text-secondary">
                            {{ $tanggal }}
                        </time>
                    </div>
                    <h1 class="font-headline text-display-lg-mobile md:text-headline-lg text-primary text-balance">
                        {{ $post['title'] }}
                    </h1>
                </header>

                @if ($post['cover_image'])
                    <figure>
                        <div class="aspect-video w-full rounded-card overflow-hidden border border-outline-subtle bg-primary-container">
                            <img
                                src="{{ $post->cover_image_url }}"
                                alt="{{ $post['title'] }}"
                                class="w-full h-full object-cover object-center"
                            />
                        </div>
                    </figure>
                @endif

                <div class="space-y-5 text-on-surface">
                    @foreach ($paragraf as $index => $teks)
                        @if ($index === 0)
                            <p class="text-body-lg text-primary font-medium text-pretty">{{ $teks }}</p>
                        @else
                            <p class="text-body-md text-on-surface-muted text-pretty">{{ $teks }}</p>
                        @endif
                    @endforeach
                </div>

                <footer class="pt-6 border-t border-outline-subtle">
                    <a
                        href="{{ route('berita.index') }}"
                        class="inline-flex items-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-surface-card text-primary border border-slate-300 hover:bg-primary-container focus-ring font-label text-label-lg transition-colors duration-state-change"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Berita</span>
                    </a>
                </footer>
            </article>
        </div>
    </div>
@endsection
