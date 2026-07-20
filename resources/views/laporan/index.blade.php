@extends('layouts.app')
@section('title', 'Laporan Penggajian')

@section('content')
<div class="space-y-6">
    <!-- Filter Section -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <form action="{{ route('laporan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Bulan</label>
                <select name="bulan" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500/20 outline-none">
                    <option value="">Semua Bulan</option>
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $i, 10)) }}
                        </option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Tahun</label>
                <input type="number" name="tahun" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500/20 outline-none" value="{{ $tahun }}">
            </div>
            <div class="flex gap-2">
                <x-ui.button variant="primary" type="submit">Filter</x-ui.button>
                <x-ui.button variant="secondary" onclick="window.location.href='{{ route('laporan.index') }}'">Reset</x-ui.button>
            </div>
            <div class="text-right">
                <x-ui.button variant="primary" onclick="window.print()">Cetak Laporan</x-ui.button>
            </div>
        </form>
    </div>

    <!-- Report Table -->
    <div id="area-laporan" class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-100 text-center">
            <h2 class="text-xl font-bold text-slate-800">LAPORAN PENGGAJIAN PEGAWAI</h2>
            <p class="text-sm text-slate-500 mt-1">
                @if($bulan) Periode Bulan: {{ date('F', mktime(0, 0, 0, $bulan, 10)) }} @endif
                @if($tahun) Tahun: {{ $tahun }} @endif
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase font-bold text-[10px] tracking-wider">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">NIP</th>
                        <th class="px-6 py-4">Nama Pegawai</th>
                        <th class="px-6 py-4">Jabatan</th>
                        <th class="px-6 py-4">Kehadiran</th>
                        <th class="px-6 py-4 text-right">Gaji Pokok</th>
                        <th class="px-6 py-4 text-right">Tunj.+Lembur</th>
                        <th class="px-6 py-4 text-right">Potongan+Alpa</th>
                        <th class="px-6 py-4 text-right">Gaji Bersih</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($penggajian as $key => $p)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">{{ $key + 1 }}</td>
                        <td class="px-6 py-4 font-mono">{{ $p->pegawai->nip }}</td>
                        <td class="px-6 py-4 font-semibold">{{ $p->pegawai->nama_pegawai }}</td>
                        <td class="px-6 py-4">{{ $p->pegawai->jabatan->nama_jabatan ?? '-' }}</td>
                        <td class="px-6 py-4 space-y-1">
                            <span class="block text-[10px] text-emerald-600">Hadir: {{ $p->jumlah_hadir }} H</span>
                            <span class="block text-[10px] text-blue-600">Lembur: {{ $p->jumlah_lembur }} J</span>
                            <span class="block text-[10px] text-red-600">Alpa: {{ $p->jumlah_alpa }} H</span>
                        </td>
                        <td class="px-6 py-4 text-right font-mono">Rp {{ number_format($p->gaji_pokok, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right font-mono">Rp {{ number_format($p->total_tunjangan + $p->upah_lembur, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right font-mono">Rp {{ number_format($p->total_potongan + $p->potongan_absen, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right font-mono font-bold text-slate-900">Rp {{ number_format($p->total_gaji, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="px-6 py-8 text-center text-slate-400">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-slate-50 font-bold">
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-right">TOTAL KESELURUHAN</td>
                        <td class="px-6 py-4 text-right font-mono">Rp {{ number_format($totalGajiPokok, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right font-mono">Rp {{ number_format($totalTunjangan + $penggajian->sum('upah_lembur'), 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right font-mono">Rp {{ number_format($totalPotongan + $penggajian->sum('potongan_absen'), 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right font-mono">Rp {{ number_format($totalBersih, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        body * { visibility: hidden; }
        #area-laporan, #area-laporan * { visibility: visible; }
        #area-laporan { position: absolute; left: 0; top: 0; width: 100%; }
        .btn, .navbar, .sidebar, form { display: none !important; }
    }
</style>
@endsection
