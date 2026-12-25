<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Panel Admin — Universitas Jarak Jauh')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="bg-surface text-on-surface font-body antialiased min-h-screen flex"
    x-data="{ sidebarOpen: false }"
    x-on:keydown.escape.window="sidebarOpen = false"
>
    <x-admin.sidebar />

    <div class="flex-1 flex flex-col min-w-0">
        <x-admin.topbar />

        <main class="flex-1 p-4 sm:p-6 lg:p-10 max-w-6xl w-full mx-auto space-y-8 min-w-0">
            @yield('content')
        </main>
    </div>
</body>
</html>
