@extends('layouts.admin')

@section('title', 'Tambah Halaman — Panel Admin UJJ')

@section('content')
    <x-admin.page-header
        :backHref="route('admin.halaman.index')"
        backLabel="Kembali ke Halaman"
        title="Tambah Halaman"
        description="Buat halaman statis baru untuk situs publik."
    />

    <form
        class="rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 sm:p-8 space-y-6"
        action="{{ route('admin.halaman.store') }}"
        method="POST"
        novalidate
    >
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-admin.input
                label="Judul"
                name="title"
                placeholder="Contoh: Visi dan Misi"
                help="Maksimal 255 karakter."
                required
            />
            <x-admin.input
                label="Slug"
                name="slug"
                placeholder="visi-dan-misi"
                help="Gunakan huruf kecil, angka, dan tanda hubung. Harus unik."
                required
            />
        </div>

        <x-admin.textarea
            label="Isi Halaman"
            name="body"
            rows="10"
            placeholder="Universitas Jarak Jauh berkomitmen menyelenggarakan pendidikan tinggi yang inklusif, bermutu, dan dapat diakses dari mana saja."
            required
        />

        <x-admin.input
            label="Meta Title (opsional)"
            name="meta_title"
            placeholder="Visi dan Misi | Universitas Jarak Jauh"
            help="Maksimal 255 karakter."
        />

        <x-admin.textarea
            label="Meta Description (opsional)"
            name="meta_description"
            rows="3"
            placeholder="Visi, misi, dan nilai Universitas Jarak Jauh dalam menyelenggarakan pendidikan tinggi secara daring."
            help="Maksimal 500 karakter."
        />

        <x-admin.select
            label="Status"
            name="status"
            :options="['draft' => 'Draf', 'published' => 'Terbit']"
            selected="draft"
            required
        />

        <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3 pt-2">
            <button
                type="submit"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                Simpan
            </button>
            <a
                href="{{ route('admin.halaman.index') }}"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-surface-card text-primary border border-slate-300 hover:bg-surface-subtle focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                Batal
            </a>
        </div>
    </form>
@endsection
