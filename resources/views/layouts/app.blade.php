<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penggajian - @yield('title')</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('logo.svg') }}">

    <!-- Kita tetap pakai Bootstrap Icons jika perlu, tapi layout pakai Tailwind -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900">

    <!-- Flexbox Layout: Sidebar (kiri) + Main Content (kanan) -->
    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-slate-200 hidden md:flex flex-col">
            <x-layout.sidebar />
        </aside>

        <!-- Main Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200">
                <x-layout.topbar />
            </header>

            <main class="p-8">
                <x-layout.alerts />
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
