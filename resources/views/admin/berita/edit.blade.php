@extends('layouts.admin')

@section('title', 'Ubah Berita — Panel Admin UJJ')

@section('content')
    @php
        $tanggalTerbit = $post['published_at'] ? \Carbon\Carbon::parse($post['published_at'])->format('Y-m-d') : '';
    @endphp

    <x-admin.page-header
        :backHref="route('admin.berita.index')"
        backLabel="Kembali ke Berita"
        title="Ubah Berita"
        description="Perbarui informasi berita, lalu simpan perubahan."
    />

    <form
        class="rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 sm:p-8 space-y-6"
        action="{{ route('admin.berita.update', $post['id']) }}"
        method="POST"
        enctype="multipart/form-data"
        novalidate
    >
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-admin.input
                label="Judul"
                name="title"
                :value="$post['title']"
                placeholder="Contoh: Pendaftaran Semester Ganjil 2026/2027 Resmi Dibuka"
                help="Maksimal 255 karakter."
                required
            />
            <x-admin.input
                label="Slug"
                name="slug"
                :value="$post['slug']"
                placeholder="pendaftaran-semester-ganjil-2026"
                help="Harus unik."
                required
            />
        </div>

        <x-admin.textarea
            label="Ringkasan (opsional)"
            name="excerpt"
            rows="3"
            :value="$post['excerpt']"
            placeholder="Tuliskan ringkasan singkat berita."
        />

        <x-admin.textarea
            label="Isi Berita"
            name="body"
            rows="8"
            :value="$post['body']"
            required
        />

        <x-admin.image-upload
            label="Gambar Sampul (opsional)"
            name="cover_image"
            :currentImage="$post->cover_image_url"
            :currentAlt="'Sampul berita '.$post['title']"
            help="JPG, PNG, atau WebP. Maksimal 2 MB."
        />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-admin.select
                label="Status"
                name="status"
                :options="['draft' => 'Draf', 'published' => 'Terbit']"
                :selected="$post['status']"
                help="Berita draf tidak tampil di halaman publik."
                required
            />
            <x-admin.input
                label="Tanggal Terbit (opsional)"
                name="published_at"
                type="date"
                :value="$tanggalTerbit"
                help="Diisi otomatis saat pertama kali diterbitkan bila dikosongkan."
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
                href="{{ route('admin.berita.index') }}"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-surface-card text-primary border border-slate-300 hover:bg-surface-subtle focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                Batal
            </a>
        </div>
    </form>
@endsection
