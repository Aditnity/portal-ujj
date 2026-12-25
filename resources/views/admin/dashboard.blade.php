@extends('layouts.admin')

@section('title', 'Dasbor — Panel Admin UJJ')

@section('content')
    <div class="space-y-1.5">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-primary">Dasbor</h1>
        <p class="text-body-md text-on-surface-muted">Selamat datang kembali, Admin.</p>
    </div>

    <section aria-label="Ringkasan Konten" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
        <article class="h-full rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 flex flex-col justify-between gap-4">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-label text-label-md text-on-surface-muted">Berita</h2>
                <span class="w-10 h-10 rounded-control bg-primary-container text-primary flex items-center justify-center" aria-hidden="true">
                    <span class="material-symbols-outlined text-[20px]">newspaper</span>
                </span>
            </div>
            <div class="space-y-1">
                <div class="font-headline text-headline-md text-primary tabular-nums">{{ $ringkasan['berita']['total'] }} konten</div>
                <p class="text-body-sm text-secondary font-medium tabular-nums">{{ $ringkasan['berita']['terbit'] }} terbit · {{ $ringkasan['berita']['draf'] }} draf</p>
            </div>
        </article>

        <article class="h-full rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 flex flex-col justify-between gap-4">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-label text-label-md text-on-surface-muted">Program Studi</h2>
                <span class="w-10 h-10 rounded-control bg-primary-container text-primary flex items-center justify-center" aria-hidden="true">
                    <span class="material-symbols-outlined text-[20px]">school</span>
                </span>
            </div>
            <div class="space-y-1">
                <div class="font-headline text-headline-md text-primary tabular-nums">{{ $ringkasan['program']['total'] }} konten</div>
                <p class="text-body-sm text-secondary font-medium tabular-nums">{{ $ringkasan['program']['terbit'] }} terbit · {{ $ringkasan['program']['draf'] }} draf</p>
            </div>
        </article>

        <article class="h-full rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 flex flex-col justify-between gap-4">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-label text-label-md text-on-surface-muted">Fasilitas</h2>
                <span class="w-10 h-10 rounded-control bg-primary-container text-primary flex items-center justify-center" aria-hidden="true">
                    <span class="material-symbols-outlined text-[20px]">apartment</span>
                </span>
            </div>
            <div class="space-y-1">
                <div class="font-headline text-headline-md text-primary tabular-nums">{{ $ringkasan['fasilitas']['total'] }} konten</div>
                <p class="text-body-sm text-secondary font-medium tabular-nums">{{ $ringkasan['fasilitas']['aktif'] }} aktif · {{ $ringkasan['fasilitas']['nonaktif'] }} nonaktif</p>
            </div>
        </article>

        <article class="h-full rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 flex flex-col justify-between gap-4">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-label text-label-md text-on-surface-muted">FAQ</h2>
                <span class="w-10 h-10 rounded-control bg-primary-container text-primary flex items-center justify-center" aria-hidden="true">
                    <span class="material-symbols-outlined text-[20px]">help</span>
                </span>
            </div>
            <div class="space-y-1">
                <div class="font-headline text-headline-md text-primary tabular-nums">{{ $ringkasan['faq']['total'] }} konten</div>
                <p class="text-body-sm text-secondary font-medium tabular-nums">{{ $ringkasan['faq']['terbit'] }} terbit · {{ $ringkasan['faq']['draf'] }} draf</p>
            </div>
        </article>
    </section>

    <section aria-labelledby="judul-akses-cepat" class="rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 sm:p-8 space-y-5">
        <h2 id="judul-akses-cepat" class="font-headline text-headline-sm text-primary">Akses Cepat</h2>
        <div class="flex flex-wrap gap-3">
            <a
                href="{{ route('admin.berita.create') }}"
                class="inline-flex items-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">edit_square</span>
                <span>Tulis Berita</span>
            </a>

            <a
                href="{{ route('admin.faq.create') }}"
                class="inline-flex items-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-surface-card text-primary border border-slate-300 hover:bg-primary-container focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add_circle</span>
                <span>Tambah FAQ</span>
            </a>

            <a
                href="{{ route('admin.hero-slide.index') }}"
                class="inline-flex items-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-surface-card text-primary border border-slate-300 hover:bg-primary-container focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">view_carousel</span>
                <span>Kelola Hero Slide</span>
            </a>

            <a
                href="{{ route('bantuan.index') }}"
                class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2.5 rounded-control text-secondary hover:bg-secondary-container/50 focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">open_in_new</span>
                <span>Buka Pusat Bantuan</span>
            </a>
        </div>
    </section>
@endsection
