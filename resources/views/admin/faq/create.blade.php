@extends('layouts.admin')

@section('title', 'Tambah FAQ — Panel Admin UJJ')

@section('content')
    @php
        $opsiKategori = $categories->pluck('name', 'id')->all();
    @endphp

    <x-admin.page-header
        :backHref="route('admin.faq.index')"
        backLabel="Kembali ke FAQ"
        title="Tambah FAQ"
        description="Tambahkan pertanyaan baru untuk ditampilkan di Pusat Bantuan."
    />

    <form
        class="rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 sm:p-8 space-y-6"
        action="{{ route('admin.faq.store') }}"
        method="POST"
        novalidate
    >
        @csrf

        <x-admin.select
            label="Kategori"
            name="faq_category_id"
            :options="$opsiKategori"
            selected=""
            placeholder="Pilih kategori"
            help="Kategori wajib dipilih."
            required
        />

        <x-admin.input
            label="Pertanyaan"
            name="question"
            placeholder="Contoh: Bagaimana cara mengisi KRS?"
            help="Maksimal 500 karakter."
            required
        />

        <x-admin.textarea
            label="Jawaban"
            name="answer"
            rows="6"
            placeholder="Masuk ke portal akademik, pilih menu KRS, lalu pilih mata kuliah sesuai jadwal. Pastikan total SKS sesuai batas yang ditentukan."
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
                help="Bilangan bulat 0–9999. Urutan berlaku di dalam kategori."
                required
            />
            <x-admin.select
                label="Status"
                name="status"
                :options="['draft' => 'Draf', 'published' => 'Terbit']"
                selected="draft"
                help="FAQ draf tidak tampil di Pusat Bantuan."
                required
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
                href="{{ route('admin.faq.index') }}"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-surface-card text-primary border border-slate-300 hover:bg-surface-subtle focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                Batal
            </a>
        </div>
    </form>
@endsection
