@extends('layouts.app')
@section('title', 'Slip Gaji')

@section('content')
    <div class="max-w-3xl mx-auto py-6">
        <div id="slip-gaji" class="bg-white p-10 rounded-3xl shadow-sm border border-slate-100">
            <!-- Header -->
            <div class="flex justify-between border-b border-slate-100 pb-6 mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900">SLIP GAJI</h2>
                    <p class="text-slate-500">Periode: {{ date('F', mktime(0, 0, 0, $penggajian->periode_bulan, 10)) }}
                        {{ $penggajian->periode_tahun }}</p>
                </div>
                <div class="text-right">
                    <h3 class="font-bold text-blue-600">IF</h3>
                    {{-- <p class="text-sm text-slate-500">PT IF</p> --}}
                </div>
            </div>

            <!-- Info Pegawai -->
            <div class="grid grid-cols-2 gap-8 mb-8">
                <div>
                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Pegawai</p>
                    <p class="font-bold text-slate-800">{{ $penggajian->pegawai->nama_pegawai }}</p>
                    <p class="text-sm text-slate-600">NIP: {{ $penggajian->pegawai->nip }}</p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Jabatan</p>
                    <p class="font-bold text-slate-800">{{ $penggajian->pegawai->jabatan->nama_jabatan ?? '-' }}</p>
                </div>
            </div>

            <!-- Rincian -->
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <h4 class="text-xs font-bold uppercase text-emerald-600 mb-3">Penghasilan</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between"><span>Gaji Pokok</span> <span>Rp
                                {{ number_format($penggajian->gaji_pokok, 0, ',', '.') }}</span></div>
                        @foreach ($penggajian->tunjangan as $t)
                            <div class="flex justify-between"><span>Tunj. {{ $t->tunjangan->nama_tunjangan }}</span>
                                <span>Rp {{ number_format($t->jumlah, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div>
                    <h4 class="text-xs font-bold uppercase text-red-600 mb-3">Potongan</h4>
                    <div class="space-y-2 text-sm">
                        @foreach ($penggajian->potongan as $p)
                            <div class="flex justify-between"><span>Pot. {{ $p->potongan->nama_potongan }}</span> <span
                                    class="text-red-600">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</span></div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Total -->
            <div class="mt-8 pt-6 border-t border-slate-100 flex justify-between items-center bg-slate-50 p-4 rounded-xl">
                <span class="font-bold uppercase text-slate-700">Total Gaji Bersih</span>
                <span class="text-xl font-bold text-slate-900">Rp
                    {{ number_format($penggajian->total_gaji, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="text-center mt-6">
            <x-ui.button variant="print" onclick="window.print()">
                Cetak Slip Gaji
            </x-ui.button>
            <x-ui.button variant="secondary" size="sm"
                onclick="window.location.href='{{ route('penggajian.index') }}'">
                Kembali
            </x-ui.button>
        </div>
    </div>
@endsection
