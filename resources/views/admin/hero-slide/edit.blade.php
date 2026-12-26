@extends('layouts.admin')

@section('title', 'Ubah Hero Slide — Panel Admin UJJ')

@section('content')
    <x-admin.page-header
        :backHref="route('admin.hero-slide.index')"
        backLabel="Kembali ke Hero Slide"
        title="Ubah Hero Slide"
        description="Perbarui konten slide, status aktif, dan urutannya."
    />

    <form
        class="rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 sm:p-8 space-y-6"
        action="{{ route('admin.hero-slide.update', $slide['id']) }}"
        method="POST"
        enctype="multipart/form-data"
        novalidate
    >
        @csrf
        @method('PUT')

        <x-admin.input
            label="Judul"
            name="title"
            :value="$slide['title']"
            placeholder="Contoh: Belajar Tanpa Batas, Raih Masa Depan"
            help="Maksimal 255 karakter."
            required
        />

        <x-admin.input
            label="Subjudul (opsional)"
            name="subtitle"
            :value="$slide['subtitle']"
            placeholder="Program studi daring yang dirancang untuk membantu Anda berkembang dari mana saja."
            help="Maksimal 255 karakter."
        />

        <x-admin.image-upload
            label="Gambar"
            name="image"
            :currentImage="$slide->image_url"
            :currentAlt="'Gambar slide '.$slide['title']"
            help="Wajib diisi. JPG, PNG, atau WebP. Maksimal 2 MB."
            :removable="false"
            required
        />

        <fieldset class="rounded-card border border-outline-subtle p-5 space-y-4">
            <legend class="px-2 font-label text-label-md text-primary">Tombol CTA (opsional)</legend>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-admin.input
                    label="Label CTA"
                    name="cta_label"
                    :value="$slide['cta_label']"
                    placeholder="Jelajahi Program Studi"
                    help="Maksimal 100 karakter."
                />
                <x-admin.input
                    label="URL CTA"
                    name="cta_url"
                    :value="$slide['cta_url']"
                    placeholder="/program-studi"
                    help="Isi keduanya atau kosongkan keduanya. Gunakan URL http:// atau https:// maupun path internal yang diawali /."
                />
            </div>
        </fieldset>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-admin.input
                label="Urutan Tampil"
                name="sort_order"
                type="number"
                :value="$slide['sort_order']"
                min="0"
                max="9999"
                help="Bilangan bulat 0–9999."
                required
            />
            <x-admin.toggle
                name="is_active"
                label="Aktifkan slide"
                help="Slide nonaktif tidak tampil di beranda."
                :checked="$slide['is_active']"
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
                href="{{ route('admin.hero-slide.index') }}"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-surface-card text-primary border border-slate-300 hover:bg-surface-subtle focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                Batal
            </a>
        </div>
    </form>
@endsection
