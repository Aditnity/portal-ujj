@extends('layouts.admin')

@section('title', 'Tambah Berita — Panel Admin UJJ')

@section('content')
    <x-admin.page-header
        :backHref="route('admin.berita.index')"
        backLabel="Kembali ke Berita"
        title="Tambah Berita"
        description="Isi informasi berita, lalu simpan sebagai draf atau terbitkan."
    />

    <form
        class="rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 sm:p-8 space-y-6"
        action="{{ route('admin.berita.store') }}"
        method="POST"
        enctype="multipart/form-data"
        novalidate
    >
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-admin.input
                label="Judul"
                name="title"
                placeholder="Contoh: Pendaftaran Semester Ganjil 2026/2027 Resmi Dibuka"
                help="Maksimal 255 karakter."
                required
            />
            <x-admin.input
                label="Slug"
                name="slug"
                placeholder="pendaftaran-semester-ganjil-2026"
                help="Gunakan huruf kecil, angka, dan tanda hubung. Harus unik."
                required
            />
        </div>

        <x-admin.textarea
            label="Ringkasan (opsional)"
            name="excerpt"
            rows="3"
            placeholder="Tuliskan ringkasan singkat berita."
        />

        <x-admin.textarea
            label="Isi Berita"
            name="body"
            rows="8"
            placeholder="Universitas Jarak Jauh membuka pendaftaran mahasiswa baru untuk Semester Ganjil 2026/2027."
            required
        />

        <x-admin.image-upload
            label="Gambar Sampul (opsional)"
            name="cover_image"
            help="JPG, PNG, atau WebP. Maksimal 2 MB."
        />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-admin.select
                label="Status"
                name="status"
                :options="['draft' => 'Draf', 'published' => 'Terbit']"
                selected="draft"
                help="Berita draf tidak tampil di halaman publik."
                required
            />
            <x-admin.input
                label="Tanggal Terbit (opsional)"
                name="published_at"
                type="date"
                help="Kosongkan untuk diisi otomatis saat status diubah menjadi Terbit."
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
                href="{{ route('admin.berita.index') }}"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-surface-card text-primary border border-slate-300 hover:bg-surface-subtle focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                Batal
            </a>
        </div>
    </form>
@endsection
