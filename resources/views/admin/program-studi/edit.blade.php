@extends('layouts.admin')

@section('title', 'Ubah Program Studi — Panel Admin UJJ')

@section('content')
    <x-admin.page-header
        :backHref="route('admin.program-studi.index')"
        backLabel="Kembali ke Program Studi"
        title="Ubah Program Studi"
        description="Perbarui informasi program studi dan urutan tampilnya."
    />

    <form
        class="rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 sm:p-8 space-y-6"
        action="{{ route('admin.program-studi.update', $program['id']) }}"
        method="POST"
        enctype="multipart/form-data"
        novalidate
    >
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-admin.input
                label="Nama Program Studi"
                name="name"
                :value="$program['name']"
                placeholder="Contoh: Sistem Informasi"
                help="Maksimal 255 karakter."
                required
            />
            <x-admin.input
                label="Slug"
                name="slug"
                :value="$program['slug']"
                placeholder="sistem-informasi"
                help="Harus unik."
                required
            />
        </div>

        <x-admin.textarea
            label="Deskripsi"
            name="description"
            rows="6"
            :value="$program['description']"
            required
        />

        <x-admin.image-upload
            label="Gambar (opsional)"
            name="image"
            :currentImage="$program->image_url"
            :currentAlt="'Ilustrasi '.$program['name']"
            help="JPG, PNG, atau WebP. Maksimal 2 MB."
        />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-admin.select
                label="Status"
                name="status"
                :options="['draft' => 'Draf', 'published' => 'Terbit']"
                :selected="$program['status']"
                required
            />
            <x-admin.input
                label="Urutan Tampil"
                name="sort_order"
                type="number"
                :value="$program['sort_order']"
                min="0"
                max="9999"
                help="Bilangan bulat 0–9999."
                required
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
                href="{{ route('admin.program-studi.index') }}"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-surface-card text-primary border border-slate-300 hover:bg-surface-subtle focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                Batal
            </a>
        </div>
    </form>
@endsection
