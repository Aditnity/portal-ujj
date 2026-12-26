<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Admin — Universitas Jarak Jauh</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased min-h-screen flex flex-col lg:flex-row">

    {{-- Panel Kiri (Desktop) / Header Ringkas (Mobile) --}}
    <aside class="bg-primary text-on-primary network-motif lg:w-5/12 xl:w-1/2 p-6 sm:p-10 lg:p-14 flex flex-col justify-between gap-8 shrink-0">
        <div class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-control bg-white/10 text-on-primary flex items-center justify-center shrink-0" aria-hidden="true">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="6" cy="7" r="2.2" fill="#F59E0B" stroke="none" />
                    <circle cx="18" cy="7" r="2.2" fill="currentColor" stroke="none" />
                    <circle cx="12" cy="18" r="2.2" fill="currentColor" stroke="none" />
                    <path d="M7.8 8.3L11 16M16.2 8.3L13 16M8.2 7h7.6" stroke-linecap="round" />
                </svg>
            </span>
            <span class="font-headline text-headline-sm text-on-primary">Universitas Jarak Jauh</span>
        </div>

        <div class="max-w-md space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-accent text-on-accent font-label text-label-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                <span>Panel Admin</span>
            </div>
            <p class="font-headline text-headline-lg-mobile lg:text-display-lg text-on-primary text-balance">
                Satu pintu untuk mengelola informasi kampus.
            </p>
        </div>

        <div class="hidden lg:block text-caption text-slate-300">
            Portal Pengelolaan Konten Resmi Universitas Jarak Jauh
        </div>
    </aside>

    {{-- Panel Kanan: Kartu Form Login --}}
    <main class="flex-1 flex flex-col justify-between p-6 sm:p-10 lg:p-14">
        <div class="flex-1 flex items-center justify-center">
            <div class="w-full max-w-md rounded-card bg-surface-card border border-outline-subtle card-shadow p-6 sm:p-8 space-y-6">
                <header class="space-y-2">
                    <h1 class="font-headline text-headline-md text-primary">Masuk Panel Admin</h1>
                    <p class="text-body-sm text-on-surface-muted">
                        Gunakan akun Admin yang terdaftar untuk melanjutkan.
                    </p>
                </header>

                @if ($errors->any())
                    <x-admin.alert tone="error">
                        {{ $errors->first() }}
                    </x-admin.alert>
                @endif

                @if (session('error'))
                    <x-admin.alert tone="error">
                        {{ session('error') }}
                    </x-admin.alert>
                @endif

                @if (session('status'))
                    <x-admin.alert tone="success">
                        {{ session('status') }}
                    </x-admin.alert>
                @endif

                <form class="space-y-5" action="{{ route('admin.login.store') }}" method="POST" novalidate>
                    @csrf

                    <label for="login-email" class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Email</span>
                        <input
                            id="login-email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            placeholder="nama@universitas.ac.id"
                            class="min-h-[44px] w-full rounded-control border border-slate-500 bg-surface-card px-3.5 py-2.5 text-body-md text-on-surface placeholder:text-slate-500 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20"
                        />
                    </label>

                    <label for="login-password" class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Password</span>
                        <input
                            id="login-password"
                            type="password"
                            name="password"
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="min-h-[44px] w-full rounded-control border border-slate-500 bg-surface-card px-3.5 py-2.5 text-body-md text-on-surface placeholder:text-slate-500 focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20"
                        />
                    </label>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-control bg-secondary text-on-secondary hover:bg-secondary-hover focus-ring font-label text-label-lg transition-colors duration-state-change"
                    >
                        Masuk
                    </button>
                </form>
            </div>
        </div>

        <footer class="pt-8 text-center">
            <p class="text-caption text-on-surface-muted">© 2026 Universitas Jarak Jauh</p>
        </footer>
    </main>

</body>
</html>
