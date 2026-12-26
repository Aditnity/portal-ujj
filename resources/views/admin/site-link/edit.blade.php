@extends('layouts.admin')

@section('title', 'Ubah Tautan Situs — Panel Admin UJJ')

@section('content')
    <x-admin.page-header
        :backHref="route('admin.site-link.index')"
        backLabel="Kembali ke Tautan Situs"
        title="Ubah Tautan Situs"
        description="Perbarui tautan footer, grup, status aktif, dan urutannya."
    />

    <form
        class="rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 sm:p-8 space-y-6"
        action="{{ route('admin.site-link.update', $link['id']) }}"
        method="POST"
        novalidate
    >
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-admin.input
                label="Label"
                name="label"
                :value="$link['label']"
                placeholder="Contoh: Portal Akademik"
                help="Maksimal 255 karakter."
                required
            />
            <x-admin.input
                label="Grup (opsional)"
                name="group_name"
                :value="$link['group_name']"
                placeholder="Layanan Akademik"
                help="Maksimal 100 karakter. Tautan dengan grup sama akan dikelompokkan di footer."
            />
        </div>

        <x-admin.input
            label="URL"
            name="url"
            :value="$link['url']"
            placeholder="https://akademik.universitasjarakjauh.ac.id"
            help="URL http:// atau https:// yang valid, atau path internal yang diawali / (bukan //)."
            required
        />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-admin.input
                label="Urutan Tampil"
                name="sort_order"
                type="number"
                :value="$link['sort_order']"
                min="0"
                max="9999"
                help="Bilangan bulat 0–9999."
                required
            />
            <x-admin.toggle
                name="is_active"
                label="Aktifkan tautan"
                help="Tautan nonaktif tidak tampil di footer."
                :checked="$link['is_active']"
            />
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3 pt-2">
            <button
                type="submit"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                Perbarui
            </button>
            <a
                href="{{ route('admin.site-link.index') }}"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-surface-card text-primary border border-slate-300 hover:bg-surface-subtle focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                Batal
            </a>
        </div>
    </form>
@endsection
