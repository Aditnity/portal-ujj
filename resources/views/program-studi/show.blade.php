@extends('layouts.app')

@section('title', $program['name'].' — Universitas Jarak Jauh')

@section('content')
    <div class="py-10 md:py-16 network-motif-light">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div>
                <a
                    href="{{ route('program-studi.index') }}"
                    class="inline-flex items-center gap-2 min-h-[44px] px-3 -ml-3 rounded-control font-label text-label-lg text-secondary hover:bg-secondary-container/40 focus-ring transition-colors duration-state-change"
                >
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Program Studi</span>
                </a>
            </div>

            <article class="rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 sm:p-10 space-y-8">
                <header class="space-y-4">
                    <span class="inline-block px-3 py-1 rounded-full bg-accent text-on-accent font-label text-label-sm">
                        Program Studi
                    </span>
                    <h1 class="font-headline text-display-lg-mobile md:text-headline-lg text-primary text-balance">
                        {{ $program['name'] }}
                    </h1>
                </header>

                @if ($program['image'])
                    <figure>
                        <div class="aspect-video w-full rounded-card overflow-hidden border border-outline-subtle bg-primary-container">
                            <img
                                src="{{ $program->image_url }}"
                                alt="Ilustrasi {{ $program['name'] }}"
                                class="w-full h-full object-cover object-center"
                            />
                        </div>
                    </figure>
                @endif

                <div class="space-y-5 text-on-surface">
                    @foreach (preg_split('/\R{2,}/', trim($program['description'])) as $index => $teks)
                        @if ($index === 0)
                            <p class="text-body-lg text-primary font-medium text-pretty">{{ $teks }}</p>
                        @else
                            <p class="text-body-md text-on-surface-muted text-pretty">{{ $teks }}</p>
                        @endif
                    @endforeach
                </div>

                <footer class="pt-6 border-t border-outline-subtle">
                    <a
                        href="{{ route('program-studi.index') }}"
                        class="inline-flex items-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-surface-card text-primary border border-slate-300 hover:bg-primary-container focus-ring font-label text-label-lg transition-colors duration-state-change"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Program Studi</span>
                    </a>
                </footer>
            </article>
        </div>
    </div>
@endsection
