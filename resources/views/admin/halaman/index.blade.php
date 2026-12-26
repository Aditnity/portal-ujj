@extends('layouts.admin')

@section('title', 'Halaman — Panel Admin UJJ')

@section('content')
    <div x-data="{ modalOpen: false, deleteAction: '' }" class="space-y-8">
        <x-admin.page-header title="Halaman" description="Kelola halaman statis seperti profil, panduan, dan kebijakan.">
            <a
                href="{{ route('admin.halaman.create') }}"
                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change w-full sm:w-auto"
            >
                + Tambah Halaman
            </a>
        </x-admin.page-header>

        @if (session('success'))
            <x-admin.alert tone="success">{{ session('success') }}</x-admin.alert>
        @endif
        @if (session('error'))
            <x-admin.alert tone="error">{{ session('error') }}</x-admin.alert>
        @endif

        @if (count($pages) > 0)
            <section aria-label="Daftar Halaman" class="rounded-card bg-surface-card border border-outline-subtle card-shadow overflow-hidden">
                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-[680px] text-left border-collapse">
                        <thead class="bg-surface-subtle border-b border-outline-subtle">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 font-label text-label-md text-primary">Judul</th>
                                <th scope="col" class="px-5 py-3.5 w-32 font-label text-label-md text-primary">Status</th>
                                <th scope="col" class="px-5 py-3.5 w-40 font-label text-label-md text-primary text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-subtle">
                            @foreach ($pages as $page)
                                <tr class="hover:bg-surface/80 transition-colors duration-state-change">
                                    <td class="px-5 py-4 align-top">
                                        <p class="font-label text-label-lg text-primary">{{ $page['title'] }}</p>
                                        <p class="mt-0.5 text-body-sm text-on-surface-muted break-all">{{ $page['slug'] }}</p>
                                    </td>
                                    <td class="px-5 py-4 align-top">
                                        @if ($page['status'] === 'published')
                                            <x-admin.badge tone="success">Terbit</x-admin.badge>
                                        @else
                                            <x-admin.badge tone="warning">Draf</x-admin.badge>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 align-top text-right">
                                        <div class="inline-flex items-center justify-end gap-1">
                                            <a
                                                href="{{ route('admin.halaman.edit', $page['id']) }}"
                                                class="inline-flex items-center min-h-[44px] px-3 rounded-control text-secondary hover:bg-secondary-container/40 focus-ring font-label text-label-md transition-colors duration-state-change"
                                            >
                                                Ubah
                                            </a>
                                            <button
                                                type="button"
                                                x-on:click="deleteAction = '{{ route('admin.halaman.destroy', $page['id']) }}'; modalOpen = true"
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
            <x-empty-state icon="description" title="Belum ada halaman statis." description="Tambahkan halaman pertama untuk melengkapi informasi universitas.">
                <a
                    href="{{ route('admin.halaman.create') }}"
                    class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change"
                >
                    + Tambah Halaman
                </a>
            </x-empty-state>
        @endif

        <x-admin.delete-modal
            title="Hapus halaman ini?"
            description="Halaman akan dihapus permanen. Tindakan ini tidak dapat dibatalkan."
        />
    </div>
@endsection
