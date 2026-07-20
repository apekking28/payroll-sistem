<!-- Mobile Navbar -->
<nav class="md:hidden bg-white border-b border-slate-200 px-4 py-3">
    <div class="flex justify-between items-center">
        <span class="font-bold text-slate-800">PayrollSys</span>
        <button class="text-slate-500" type="button" data-bs-toggle="collapse" data-bs-target="#mobileMenu">
            <i class="bi bi-list text-2xl"></i>
        </button>
    </div>
    <div class="collapse mt-4 border-t pt-4" id="mobileMenu">
        <ul class="space-y-2">
            <li><a class="block text-slate-600 hover:text-blue-600 font-medium" href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="pt-2">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <x-ui.button variant="danger" size="sm" type="submit" class="w-full">Logout</x-ui.button>
                </form>
            </li>
        </ul>
    </div>
</nav>

<!-- Desktop Topbar -->
<header class="hidden md:flex h-20 items-center justify-between px-8 bg-white border-b border-slate-200">
    <h1 class="text-lg font-bold text-slate-800 tracking-tight">@yield('title')</h1>

    <div class="flex items-center gap-4">
        @auth
            <!-- User Profile Info -->
            <div class="flex items-center gap-3 pr-4 border-r border-slate-200">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-xs">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <span class="text-sm font-semibold text-slate-700">{{ Auth::user()->name }}</span>
            </div>

            <!-- Logout Button -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <x-ui.button variant="danger" size="sm" type="submit">
                    Logout
                </x-ui.button>
            </form>
        @endauth
    </div>
</header>
