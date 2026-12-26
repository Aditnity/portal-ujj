@extends('layouts.admin')

@section('title', 'Tambah Tautan Situs — Panel Admin UJJ')

@section('content')
    <x-admin.page-header
        :backHref="route('admin.site-link.index')"
        backLabel="Kembali ke Tautan Situs"
        title="Tambah Tautan Situs"
        description="Tambahkan tautan baru untuk footer situs publik."
    />

    <form
        class="rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 sm:p-8 space-y-6"
        action="{{ route('admin.site-link.store') }}"
        method="POST"
        novalidate
    >
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-admin.input
                label="Label"
                name="label"
                placeholder="Contoh: Portal Akademik"
                help="Maksimal 255 karakter."
                required
            />
            <x-admin.input
                label="Grup (opsional)"
                name="group_name"
                placeholder="Layanan Akademik"
                help="Maksimal 100 karakter. Tautan dengan grup sama akan dikelompokkan di footer."
            />
        </div>

        <x-admin.input
            label="URL"
            name="url"
            placeholder="https://akademik.universitasjarakjauh.ac.id"
            help="Gunakan URL http:// atau https:// yang valid, atau path internal yang diawali / (bukan //). Maksimal 2048 karakter."
            required
        />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-admin.input
                label="Urutan Tampil"
                name="sort_order"
                type="number"
                value="1"
                min="0"
                max="9999"
                help="Bilangan bulat 0–9999."
                required
            />
            <x-admin.toggle
                name="is_active"
                label="Aktifkan tautan"
                help="Tautan nonaktif tidak tampil di footer."
                :checked="true"
            />
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3 pt-2">
            <button
                type="submit"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                Simpan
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
