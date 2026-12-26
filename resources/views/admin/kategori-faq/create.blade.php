@extends('layouts.admin')

@section('title', 'Tambah Kategori FAQ — Panel Admin UJJ')

@section('content')
    <x-admin.page-header
        :backHref="route('admin.kategori-faq.index')"
        backLabel="Kembali ke Kategori FAQ"
        title="Tambah Kategori FAQ"
        description="Buat kategori baru untuk mengelompokkan pertanyaan di Pusat Bantuan."
    />

    <form
        class="rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 sm:p-8 space-y-6"
        action="{{ route('admin.kategori-faq.store') }}"
        method="POST"
        novalidate
    >
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-admin.input
                label="Nama Kategori"
                name="name"
                placeholder="Contoh: Akademik"
                help="Maksimal 255 karakter."
                required
            />
            <x-admin.input
                label="Slug"
                name="slug"
                placeholder="akademik"
                help="Gunakan huruf kecil, angka, dan tanda hubung. Harus unik."
                required
            />
        </div>

        <x-admin.textarea
            label="Deskripsi (opsional)"
            name="description"
            rows="3"
            placeholder="Pertanyaan seputar KRS, cuti akademik, dan kegiatan belajar."
            help="Maksimal 500 karakter."
        />

        <x-admin.input
            label="Urutan Tampil"
            name="sort_order"
            type="number"
            value="1"
            min="0"
            max="9999"
            help="Bilangan bulat 0–9999. Angka lebih kecil tampil lebih dahulu."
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
                href="{{ route('admin.kategori-faq.index') }}"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-surface-card text-primary border border-slate-300 hover:bg-surface-subtle focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                Batal
            </a>
        </div>
    </form>
@endsection
