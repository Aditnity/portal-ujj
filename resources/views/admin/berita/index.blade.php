@extends('layouts.admin')

@section('title', 'Berita — Panel Admin UJJ')

@section('content')
    <div x-data="{ modalOpen: false, deleteAction: '' }" class="space-y-8">
        <x-admin.page-header title="Berita" description="Kelola berita yang tampil di halaman publik.">
            <a
                href="{{ route('admin.berita.create') }}"
                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change w-full sm:w-auto"
            >
                + Tambah Berita
            </a>
        </x-admin.page-header>

        @if (session('success'))
            <x-admin.alert tone="success">{{ session('success') }}</x-admin.alert>
        @endif
        @if (session('error'))
            <x-admin.alert tone="error">{{ session('error') }}</x-admin.alert>
        @endif

        @if (count($posts) > 0)
            <section aria-label="Daftar Berita" class="rounded-card bg-surface-card border border-outline-subtle card-shadow overflow-hidden">
                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-[760px] text-left border-collapse">
                        <thead class="bg-surface-subtle border-b border-outline-subtle">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 font-label text-label-md text-primary">Berita</th>
                                <th scope="col" class="px-5 py-3.5 w-32 font-label text-label-md text-primary">Status</th>
                                <th scope="col" class="px-5 py-3.5 w-44 font-label text-label-md text-primary">Tanggal Terbit</th>
                                <th scope="col" class="px-5 py-3.5 w-40 font-label text-label-md text-primary text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-subtle">
                            @foreach ($posts as $post)
                                <tr class="hover:bg-surface/80 transition-colors duration-state-change">
                                    <td class="px-5 py-4 align-top">
                                        <div class="flex items-start gap-3">
                                            @if ($post['cover_image'])
                                                <img
                                                    src="{{ $post->cover_image_url }}"
                                                    alt="Sampul {{ $post['title'] }}"
                                                    class="w-16 h-12 rounded-control object-cover border border-outline-subtle shrink-0"
                                                />
                                            @else
                                                <span class="w-16 h-12 rounded-control bg-primary-container text-primary flex items-center justify-center shrink-0" aria-hidden="true">
                                                    <span class="material-symbols-outlined text-[22px]">newspaper</span>
                                                </span>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="font-label text-label-lg text-primary">{{ $post['title'] }}</p>
                                                <p class="mt-0.5 text-body-sm text-on-surface-muted break-all">{{ $post['slug'] }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 align-top">
                                        @if ($post['status'] === 'published')
                                            <x-admin.badge tone="success">Terbit</x-admin.badge>
                                        @else
                                            <x-admin.badge tone="warning">Draf</x-admin.badge>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 align-top text-body-sm text-on-surface-muted">
                                        {{ $post['published_at'] ? \Carbon\Carbon::parse($post['published_at'])->locale('id')->translatedFormat('j F Y') : '—' }}
                                    </td>
                                    <td class="px-5 py-4 align-top text-right">
                                        <div class="inline-flex items-center justify-end gap-1">
                                            <a
                                                href="{{ route('admin.berita.edit', $post['id']) }}"
                                                class="inline-flex items-center min-h-[44px] px-3 rounded-control text-secondary hover:bg-secondary-container/40 focus-ring font-label text-label-md transition-colors duration-state-change"
                                            >
                                                Ubah
                                            </a>
                                            <button
                                                type="button"
                                                x-on:click="deleteAction = '{{ route('admin.berita.destroy', $post['id']) }}'; modalOpen = true"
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
            <x-empty-state icon="newspaper" title="Belum ada berita." description="Tambahkan berita pertama untuk mulai mengisi halaman publik.">
                <a
                    href="{{ route('admin.berita.create') }}"
                    class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change"
                >
                    + Tambah Berita
                </a>
            </x-empty-state>
        @endif

        <x-admin.delete-modal
            title="Hapus berita ini?"
            description="Berita dan gambar sampul terkait akan dihapus. Tindakan ini tidak dapat dibatalkan."
        />
    </div>
@endsection
