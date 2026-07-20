@extends('layouts.app')
@section('title', 'Data Penggajian')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Daftar Penggajian</h2>
            <p class="text-sm text-slate-500">Rekapitulasi transaksi gaji pegawai.</p>
        </div>
        <x-ui.button variant="primary" onclick="window.location.href='{{ route('penggajian.create') }}'">
            Buat Transaksi Baru
        </x-ui.button>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 uppercase font-bold text-xs tracking-wider">
                <tr>
                    <th class="px-6 py-4">Periode</th>
                    <th class="px-6 py-4">Pegawai</th>
                    <th class="px-6 py-4 text-right">Total Gaji Bersih</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($penggajian as $p)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-slate-900">{{ date('F', mktime(0, 0, 0, $p->periode_bulan, 10)) }} {{ $p->periode_tahun }}</td>
                    <td class="px-6 py-4 text-slate-700">{{ $p->pegawai->nama_pegawai }}</td>
                    <td class="px-6 py-4 text-right font-mono font-semibold text-slate-900">Rp {{ number_format($p->total_gaji, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <x-ui.button variant="ghost" size="sm" onclick="window.location.href='{{ route('penggajian.show', $p->id) }}'">Slip Gaji</x-ui.button>
                        <form action="{{ route('penggajian.destroy', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf @method('DELETE')
                            <x-ui.button variant="danger" size="sm" type="submit">Hapus</x-ui.button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400 italic">Data belum tersedia.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
