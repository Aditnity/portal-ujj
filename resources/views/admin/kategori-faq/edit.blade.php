@extends('layouts.admin')

@section('title', 'Ubah Kategori FAQ — Panel Admin UJJ')

@section('content')
    <x-admin.page-header
        :backHref="route('admin.kategori-faq.index')"
        backLabel="Kembali ke Kategori FAQ"
        title="Ubah Kategori FAQ"
        description="Perbarui nama, deskripsi, slug, dan urutan kategori."
    />

    <form
        class="rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 sm:p-8 space-y-6"
        action="{{ route('admin.kategori-faq.update', $category['id']) }}"
        method="POST"
        novalidate
    >
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-admin.input
                label="Nama Kategori"
                name="name"
                :value="$category['name']"
                placeholder="Contoh: Akademik"
                help="Maksimal 255 karakter."
                required
            />
            <x-admin.input
                label="Slug"
                name="slug"
                :value="$category['slug']"
                placeholder="akademik"
                help="Harus unik."
                required
            />
        </div>

        <x-admin.textarea
            label="Deskripsi (opsional)"
            name="description"
            rows="3"
            :value="$category['description']"
            placeholder="Pertanyaan seputar KRS, cuti akademik, dan kegiatan belajar."
            help="Maksimal 500 karakter."
        />

        <x-admin.input
            label="Urutan Tampil"
            name="sort_order"
            type="number"
            :value="$category['sort_order']"
            min="0"
            max="9999"
            help="Bilangan bulat 0–9999."
            required
        />

        <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3 pt-2">
            <button
                type="submit"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                Perbarui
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
