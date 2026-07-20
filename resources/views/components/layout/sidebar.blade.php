<aside class="w-64 bg-white border-r border-slate-200 flex flex-col h-full shadow-sm">
    <!-- Brand -->
    <div class="h-20 flex items-center px-8 border-b border-slate-100">
        <span class="text-2xl font-black text-slate-900 tracking-tight">
            <span class="text-blue-600">IF</span>
        </span>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 space-y-8 overflow-y-auto">

        <!-- Dashboard Link -->
        <div>
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700 shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i class="bi bi-speedometer2 text-lg"></i>
                Dashboard
            </a>
        </div>

        <!-- Master Data Group -->
        <div>
            <h3 class="px-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2">Master Data</h3>
            <div class="space-y-1">
                @php
                    $masterLinks = [
                        ['route' => 'jabatan.index', 'label' => 'Jabatan', 'icon' => 'bi-briefcase'],
                        ['route' => 'departemen.index', 'label' => 'Departemen', 'icon' => 'bi-building'],
                        ['route' => 'pegawai.index', 'label' => 'Pegawai', 'icon' => 'bi-people'],
                        ['route' => 'tunjangan.index', 'label' => 'Tunjangan', 'icon' => 'bi-cash-coin'],
                        ['route' => 'potongan.index', 'label' => 'Potongan', 'icon' => 'bi-scissors'],
                    ];
                @endphp
                @foreach($masterLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-medium transition-all duration-200 {{ request()->routeIs(explode('.', $link['route'])[0].'.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <i class="bi {{ $link['icon'] }} text-lg"></i>
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Transaksi Group -->
        <div>
            <h3 class="px-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2">Transaksi</h3>
            <div class="space-y-1">
                <a href="{{ route('penggajian.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('penggajian.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                    <i class="bi bi-receipt text-lg"></i> Penggajian
                </a>
                <a href="{{ route('laporan.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('laporan.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                    <i class="bi bi-graph-up-arrow text-lg"></i> Laporan
                </a>
            </div>
        </div>
    </nav>
</aside>
