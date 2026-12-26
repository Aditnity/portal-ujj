@extends('layouts.admin')

@section('title', 'Ubah Halaman — Panel Admin UJJ')

@section('content')
    <x-admin.page-header
        :backHref="route('admin.halaman.index')"
        backLabel="Kembali ke Halaman"
        title="Ubah Halaman"
        description="Perbarui isi dan status halaman statis."
    />

    <form
        class="rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 sm:p-8 space-y-6"
        action="{{ route('admin.halaman.update', $page['id']) }}"
        method="POST"
        novalidate
    >
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-admin.input
                label="Judul"
                name="title"
                :value="$page['title']"
                placeholder="Contoh: Visi dan Misi"
                help="Maksimal 255 karakter."
                required
            />
            <x-admin.input
                label="Slug"
                name="slug"
                :value="$page['slug']"
                placeholder="visi-dan-misi"
                help="Harus unik."
                required
            />
        </div>

        <x-admin.textarea
            label="Isi Halaman"
            name="body"
            rows="10"
            :value="$page['body']"
            required
        />

        <x-admin.input
            label="Meta Title (opsional)"
            name="meta_title"
            :value="$page['meta_title']"
            placeholder="Visi dan Misi | Universitas Jarak Jauh"
            help="Maksimal 255 karakter."
        />

        <x-admin.textarea
            label="Meta Description (opsional)"
            name="meta_description"
            rows="3"
            :value="$page['meta_description']"
            placeholder="Visi, misi, dan nilai Universitas Jarak Jauh dalam menyelenggarakan pendidikan tinggi secara daring."
            help="Maksimal 500 karakter."
        />

        <x-admin.select
            label="Status"
            name="status"
            :options="['draft' => 'Draf', 'published' => 'Terbit']"
            :selected="$page['status']"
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
                href="{{ route('admin.halaman.index') }}"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-surface-card text-primary border border-slate-300 hover:bg-surface-subtle focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                Batal
            </a>
        </div>
    </form>
@endsection
