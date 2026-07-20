@extends('layouts.app')

@section('title', 'Dashboard Overview')

@section('content')
<div class="px-4 md:px-0">
    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Pegawai -->
        <!-- Hapus kelas 'card', ganti dengan container div murni Tailwind -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm transition-all hover:shadow-md">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Total Pegawai</p>
            <h3 class="text-4xl font-extrabold text-slate-900 tracking-tight">{{ $totalPegawai }}</h3>
        </div>

        <!-- Jabatan -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm transition-all hover:shadow-md">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Jenis Jabatan</p>
            <h3 class="text-4xl font-extrabold text-slate-900 tracking-tight">{{ $totalJabatan }}</h3>
        </div>

        <!-- Departemen -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm transition-all hover:shadow-md">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Departemen</p>
            <h3 class="text-4xl font-extrabold text-slate-900 tracking-tight">{{ $totalDepartemen }}</h3>
        </div>

        <!-- Pengeluaran Gaji -->
        <div class="bg-slate-900 p-6 rounded-3xl shadow-xl shadow-slate-200">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Gaji Bulan Ini</p>
            <h3 class="text-2xl font-bold text-white tracking-tight">Rp {{ number_format($totalPenggajianBulanIni, 0, ',', '.') }}</h3>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="bg-white p-10 rounded-[2rem] border border-slate-100 shadow-sm">
        <div class="max-w-2xl">
            <h2 class="text-4xl font-extrabold text-slate-900 mb-4 tracking-tight">Sistem Penggajian Modern</h2>
            <p class="text-lg text-slate-600 mb-8 leading-relaxed">
                Kelola data jabatan, departemen, tunjangan, potongan, dan transaksi penggajian bulanan dengan alur kerja yang efisien.
            </p>

            <div class="flex gap-4">
                <x-ui.button variant="primary" onclick="window.location.href='{{ route('penggajian.create') }}'" class="!px-6 !py-3 !rounded-2xl">
                    Buat Transaksi
                </x-ui.button>
                <x-ui.button variant="secondary" onclick="window.location.href='{{ route('pegawai.index') }}'" class="!px-6 !py-3 !rounded-2xl bg-slate-100 hover:bg-slate-200">
                    Kelola Pegawai
                </x-ui.button>
            </div>
        </div>
    </div>
</div>
@endsection
