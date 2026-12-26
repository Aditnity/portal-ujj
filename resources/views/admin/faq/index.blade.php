@extends('layouts.admin')

@section('title', 'FAQ — Panel Admin UJJ')

@section('content')
    <div x-data="{ modalOpen: false, deleteAction: '' }" class="space-y-8">
        <x-admin.page-header title="FAQ" description="Kelola pertanyaan, jawaban, kategori, urutan, dan status terbit FAQ.">
            <a
                href="{{ route('admin.faq.create') }}"
                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change w-full sm:w-auto"
            >
                + Tambah FAQ
            </a>
        </x-admin.page-header>

        @if (session('success'))
            <x-admin.alert tone="success">{{ session('success') }}</x-admin.alert>
        @endif
        @if (session('error'))
            <x-admin.alert tone="error">{{ session('error') }}</x-admin.alert>
        @endif

        @if (count($faqs) > 0)
            <section aria-label="Daftar FAQ" class="rounded-card bg-surface-card border border-outline-subtle card-shadow overflow-hidden">
                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-[820px] text-left border-collapse">
                        <thead class="bg-surface-subtle border-b border-outline-subtle">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 w-24 font-label text-label-md text-primary">Urutan</th>
                                <th scope="col" class="px-5 py-3.5 font-label text-label-md text-primary">Pertanyaan</th>
                                <th scope="col" class="px-5 py-3.5 w-40 font-label text-label-md text-primary">Kategori</th>
                                <th scope="col" class="px-5 py-3.5 w-32 font-label text-label-md text-primary">Status</th>
                                <th scope="col" class="px-5 py-3.5 w-40 font-label text-label-md text-primary text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-subtle">
                            @foreach ($faqs as $faq)
                                @php
                                    $kategori = $faq->category;
                                @endphp
                                <tr class="hover:bg-surface/80 transition-colors duration-state-change">
                                    <td class="px-5 py-4 align-top font-label text-label-md text-primary tabular-nums">{{ $faq['sort_order'] }}</td>
                                    <td class="px-5 py-4 align-top">
                                        <p class="font-label text-label-lg text-primary">{{ $faq['question'] }}</p>
                                        <p class="mt-1 text-body-sm text-on-surface-muted line-clamp-1">{{ $faq['answer'] }}</p>
                                    </td>
                                    <td class="px-5 py-4 align-top text-body-sm text-on-surface-muted">{{ $kategori?->name ?? '' }}</td>
                                    <td class="px-5 py-4 align-top">
                                        @if ($faq['status'] === 'published')
                                            <x-admin.badge tone="success">Terbit</x-admin.badge>
                                        @else
                                            <x-admin.badge tone="warning">Draf</x-admin.badge>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 align-top text-right">
                                        <div class="inline-flex items-center justify-end gap-1">
                                            <a
                                                href="{{ route('admin.faq.edit', $faq['id']) }}"
                                                class="inline-flex items-center min-h-[44px] px-3 rounded-control text-secondary hover:bg-secondary-container/40 focus-ring font-label text-label-md transition-colors duration-state-change"
                                            >
                                                Ubah
                                            </a>
                                            <button
                                                type="button"
                                                x-on:click="deleteAction = '{{ route('admin.faq.destroy', $faq['id']) }}'; modalOpen = true"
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
            <x-empty-state icon="help" title="Belum ada FAQ." description="Tambahkan pertanyaan pertama untuk Pusat Bantuan.">
                <a
                    href="{{ route('admin.faq.create') }}"
                    class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change"
                >
                    + Tambah FAQ
                </a>
            </x-empty-state>
        @endif

        <x-admin.delete-modal
            title="Hapus FAQ ini?"
            description="FAQ akan dihapus permanen. Tindakan ini tidak dapat dibatalkan."
        />
    </div>
@endsection
