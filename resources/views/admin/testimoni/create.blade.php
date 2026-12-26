@extends('layouts.admin')

@section('title', 'Tambah Testimoni — Panel Admin UJJ')

@section('content')
    <x-admin.page-header
        :backHref="route('admin.testimoni.index')"
        backLabel="Kembali ke Testimoni"
        title="Tambah Testimoni"
        description="Tambahkan testimoni baru untuk ditampilkan di beranda."
    />

    <form
        class="rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 sm:p-8 space-y-6"
        action="{{ route('admin.testimoni.store') }}"
        method="POST"
        enctype="multipart/form-data"
        novalidate
    >
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-admin.input
                label="Nama"
                name="name"
                placeholder="Contoh: Rina Kartika"
                help="Maksimal 255 karakter."
                required
            />
            <x-admin.input
                label="Peran/Afiliasi (opsional)"
                name="role_affiliation"
                placeholder="Alumni Sistem Informasi"
                help="Maksimal 255 karakter."
            />
        </div>

        <x-admin.textarea
            label="Kutipan"
            name="quote"
            rows="4"
            placeholder="Kuliah daring membuat saya bisa tetap bekerja sambil menyelesaikan studi. Dosen dan layanan akademik sangat membantu."
            required
        />

        <x-admin.image-upload
            label="Foto (opsional)"
            name="photo"
            shape="circle"
            help="JPG, PNG, atau WebP. Maksimal 2 MB."
            actionLabel="Ganti Foto"
            removeLabel="Hapus Foto"
            placeholder="Tarik foto ke sini atau pilih file"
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
                label="Aktifkan testimoni"
                help="Testimoni nonaktif tidak tampil di beranda."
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
                href="{{ route('admin.testimoni.index') }}"
                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-surface-card text-primary border border-slate-300 hover:bg-surface-subtle focus-ring font-label text-label-lg transition-colors duration-state-change"
            >
                Batal
            </a>
        </div>
    </form>
@endsection
