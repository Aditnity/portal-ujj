@extends('layouts.admin')

@section('title', 'Kategori FAQ — Panel Admin UJJ')

@section('content')
    <div x-data="{ modalOpen: false, deleteAction: '' }" class="space-y-8">
        <x-admin.page-header title="Kategori FAQ" description="Kelola kategori untuk mengelompokkan pertanyaan di Pusat Bantuan.">
            <a
                href="{{ route('admin.kategori-faq.create') }}"
                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change w-full sm:w-auto"
            >
                + Tambah Kategori
            </a>
        </x-admin.page-header>

        @if (session('success'))
            <x-admin.alert tone="success">{{ session('success') }}</x-admin.alert>
        @endif
        @if (session('error'))
            <x-admin.alert tone="error">{{ session('error') }}</x-admin.alert>
        @endif

        @if (count($categories) > 0)
            <section aria-label="Daftar Kategori FAQ" class="rounded-card bg-surface-card border border-outline-subtle card-shadow overflow-hidden">
                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-[720px] text-left border-collapse">
                        <thead class="bg-surface-subtle border-b border-outline-subtle">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 w-24 font-label text-label-md text-primary">Urutan</th>
                                <th scope="col" class="px-5 py-3.5 font-label text-label-md text-primary">Kategori</th>
                                <th scope="col" class="px-5 py-3.5 w-36 font-label text-label-md text-primary">Jumlah FAQ</th>
                                <th scope="col" class="px-5 py-3.5 w-40 font-label text-label-md text-primary text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-subtle">
                            @foreach ($categories as $category)
                                @php
                                    $jumlahFaq = $category->faqs_count;
                                @endphp
                                <tr class="hover:bg-surface/80 transition-colors duration-state-change">
                                    <td class="px-5 py-4 align-top font-label text-label-md text-primary tabular-nums">{{ $category['sort_order'] }}</td>
                                    <td class="px-5 py-4 align-top">
                                        <p class="font-label text-label-lg text-primary">{{ $category['name'] }}</p>
                                        <p class="mt-0.5 text-body-sm text-on-surface-muted break-all">{{ $category['slug'] }}</p>
                                    </td>
                                    <td class="px-5 py-4 align-top text-body-sm text-on-surface-muted tabular-nums">{{ $jumlahFaq }} FAQ</td>
                                    <td class="px-5 py-4 align-top text-right">
                                        <div class="inline-flex items-center justify-end gap-1">
                                            <a
                                                href="{{ route('admin.kategori-faq.edit', $category['id']) }}"
                                                class="inline-flex items-center min-h-[44px] px-3 rounded-control text-secondary hover:bg-secondary-container/40 focus-ring font-label text-label-md transition-colors duration-state-change"
                                            >
                                                Ubah
                                            </a>
                                            <button
                                                type="button"
                                                x-on:click="deleteAction = '{{ route('admin.kategori-faq.destroy', $category['id']) }}'; modalOpen = true"
                                                class="inline-flex items-center min-h-[44px] px-3 rounded-control text-error hover:bg-error-container/50 focus-ring font-label text-label-md transition-colors duration-state-change"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @else
            <x-empty-state icon="folder" title="Belum ada kategori FAQ." description="Tambahkan kategori untuk mulai mengelompokkan FAQ.">
                <a
                    href="{{ route('admin.kategori-faq.create') }}"
                    class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change"
                >
                    + Tambah Kategori
                </a>
            </x-empty-state>
        @endif

        <x-admin.delete-modal
            title="Hapus kategori ini?"
            description="Kategori hanya dapat dihapus jika tidak memiliki FAQ."
        />
    </div>
@endsection
