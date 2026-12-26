@extends('layouts.admin')

@section('title', 'Hero Slide — Panel Admin UJJ')

@section('content')
    <div x-data="{ modalOpen: false, deleteAction: '' }" class="space-y-8">
        <x-admin.page-header title="Hero Slide" description="Kelola slide banner beranda, urutan, dan status aktifnya.">
            <a
                href="{{ route('admin.hero-slide.create') }}"
                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change w-full sm:w-auto"
            >
                + Tambah Hero Slide
            </a>
        </x-admin.page-header>

        @if (session('success'))
            <x-admin.alert tone="success">{{ session('success') }}</x-admin.alert>
        @endif
        @if (session('error'))
            <x-admin.alert tone="error">{{ session('error') }}</x-admin.alert>
        @endif

        @if (count($slides) > 0)
            <section aria-label="Daftar Hero Slide" class="rounded-card bg-surface-card border border-outline-subtle card-shadow overflow-hidden">
                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-[820px] text-left border-collapse">
                        <thead class="bg-surface-subtle border-b border-outline-subtle">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 w-24 font-label text-label-md text-primary">Urutan</th>
                                <th scope="col" class="px-5 py-3.5 font-label text-label-md text-primary">Slide</th>
                                <th scope="col" class="px-5 py-3.5 w-32 font-label text-label-md text-primary">Status</th>
                                <th scope="col" class="px-5 py-3.5 w-40 font-label text-label-md text-primary text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-subtle">
                            @foreach ($slides as $slide)
                                <tr class="hover:bg-surface/80 transition-colors duration-state-change">
                                    <td class="px-5 py-4 align-top font-label text-label-md text-primary tabular-nums">{{ $slide['sort_order'] }}</td>
                                    <td class="px-5 py-4 align-top">
                                        <div class="flex items-start gap-3">
                                            <img
                                                src="{{ $slide->image_url }}"
                                                alt="Gambar slide {{ $slide['title'] }}"
                                                class="w-20 h-12 rounded-control object-cover border border-outline-subtle shrink-0"
                                            />
                                            <div class="min-w-0">
                                                <p class="font-label text-label-lg text-primary">{{ $slide['title'] }}</p>
                                                @if ($slide['subtitle'])
                                                    <p class="mt-0.5 text-body-sm text-on-surface-muted line-clamp-2">{{ $slide['subtitle'] }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 align-top">
                                        @if ($slide['is_active'])
                                            <x-admin.badge tone="success">Aktif</x-admin.badge>
                                        @else
                                            <x-admin.badge tone="neutral">Nonaktif</x-admin.badge>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 align-top text-right">
                                        <div class="inline-flex items-center justify-end gap-1">
                                            <a
                                                href="{{ route('admin.hero-slide.edit', $slide['id']) }}"
                                                class="inline-flex items-center min-h-[44px] px-3 rounded-control text-secondary hover:bg-secondary-container/40 focus-ring font-label text-label-md transition-colors duration-state-change"
                                            >
                                                Ubah
                                            </a>
                                            <button
                                                type="button"
                                                x-on:click="deleteAction = '{{ route('admin.hero-slide.destroy', $slide['id']) }}'; modalOpen = true"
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
            <x-empty-state icon="view_carousel" title="Belum ada hero slide." description="Tambahkan slide agar beranda menampilkan banner utama.">
                <a
                    href="{{ route('admin.hero-slide.create') }}"
                    class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change"
                >
                    + Tambah Hero Slide
                </a>
            </x-empty-state>
        @endif

        <x-admin.delete-modal
            title="Hapus hero slide ini?"
            description="Slide dan gambar terkait akan dihapus. Tindakan ini tidak dapat dibatalkan."
        />
    </div>
@endsection
