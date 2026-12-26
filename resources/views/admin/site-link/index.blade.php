@extends('layouts.admin')

@section('title', 'Tautan Situs — Panel Admin UJJ')

@section('content')
    <div x-data="{ modalOpen: false, deleteAction: '' }" class="space-y-8">
        <x-admin.page-header title="Tautan Situs" description="Kelola tautan yang tampil di footer, grup, dan urutannya.">
            <a
                href="{{ route('admin.site-link.create') }}"
                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change w-full sm:w-auto"
            >
                + Tambah Tautan
            </a>
        </x-admin.page-header>

        @if (session('success'))
            <x-admin.alert tone="success">{{ session('success') }}</x-admin.alert>
        @endif
        @if (session('error'))
            <x-admin.alert tone="error">{{ session('error') }}</x-admin.alert>
        @endif

        @if (count($links) > 0)
            <section aria-label="Daftar Tautan Situs" class="rounded-card bg-surface-card border border-outline-subtle card-shadow overflow-hidden">
                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-[860px] text-left border-collapse">
                        <thead class="bg-surface-subtle border-b border-outline-subtle">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 w-24 font-label text-label-md text-primary">Urutan</th>
                                <th scope="col" class="px-5 py-3.5 font-label text-label-md text-primary">Tautan</th>
                                <th scope="col" class="px-5 py-3.5 w-44 font-label text-label-md text-primary">Grup</th>
                                <th scope="col" class="px-5 py-3.5 w-32 font-label text-label-md text-primary">Status</th>
                                <th scope="col" class="px-5 py-3.5 w-40 font-label text-label-md text-primary text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-subtle">
                            @foreach ($links as $link)
                                <tr class="hover:bg-surface/80 transition-colors duration-state-change">
                                    <td class="px-5 py-4 align-top font-label text-label-md text-primary tabular-nums">{{ $link['sort_order'] }}</td>
                                    <td class="px-5 py-4 align-top">
                                        <p class="font-label text-label-lg text-primary">{{ $link['label'] }}</p>
                                        <p class="mt-0.5 text-body-sm text-on-surface-muted break-all">{{ $link['url'] }}</p>
                                    </td>
                                    <td class="px-5 py-4 align-top text-body-sm text-on-surface-muted">{{ $link['group_name'] ?: '—' }}</td>
                                    <td class="px-5 py-4 align-top">
                                        @if ($link['is_active'])
                                            <x-admin.badge tone="success">Aktif</x-admin.badge>
                                        @else
                                            <x-admin.badge tone="neutral">Nonaktif</x-admin.badge>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 align-top text-right">
                                        <div class="inline-flex items-center justify-end gap-1">
                                            <a
                                                href="{{ route('admin.site-link.edit', $link['id']) }}"
                                                class="inline-flex items-center min-h-[44px] px-3 rounded-control text-secondary hover:bg-secondary-container/40 focus-ring font-label text-label-md transition-colors duration-state-change"
                                            >
                                                Ubah
                                            </a>
                                            <button
                                                type="button"
                                                x-on:click="deleteAction = '{{ route('admin.site-link.destroy', $link['id']) }}'; modalOpen = true"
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
            <x-empty-state icon="link" title="Belum ada tautan situs." description="Tambahkan tautan untuk ditampilkan di footer.">
                <a
                    href="{{ route('admin.site-link.create') }}"
                    class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change"
                >
                    + Tambah Tautan
                </a>
            </x-empty-state>
        @endif

        <x-admin.delete-modal
            title="Hapus tautan ini?"
            description="Tautan akan dihapus dari footer. Tindakan ini tidak dapat dibatalkan."
        />
    </div>
@endsection
