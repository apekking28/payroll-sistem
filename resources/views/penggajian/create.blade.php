@extends('layouts.app')

@section('title', 'Buat Transaksi Penggajian')

@section('content')
<div class="max-w-4xl mx-auto py-6">
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
        <h2 class="text-xl font-bold text-slate-800 mb-6">Buat Transaksi Penggajian</h2>

        <form action="{{ route('penggajian.store') }}" method="POST">
            @csrf

            <!-- Bagian 1: Informasi Dasar -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="md:col-span-1">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Pilih Pegawai</label>
                    <select name="pegawai_id" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500/20 outline-none" required>
                        <option value="">-- Pilih Pegawai --</option>
                        @foreach($pegawai as $p)
                            <option value="{{ $p->id }}" {{ old('pegawai_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->nip }} - {{ $p->nama_pegawai }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Periode Bulan</label>
                    <select name="periode_bulan" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500/20 outline-none" required>
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ (old('periode_bulan') ?? date('n')) == $i ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $i, 10)) }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Periode Tahun</label>
                    <input type="number" name="periode_tahun" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500/20 outline-none" value="{{ old('periode_tahun', date('Y')) }}" required>
                </div>
            </div>

            <!-- Bagian 2: Data Kehadiran & Lembur -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 bg-slate-50 p-6 rounded-2xl border border-slate-100">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Jumlah Hadir (Hari)</label>
                    <input type="number" name="jumlah_hadir" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500/20 outline-none" value="{{ old('jumlah_hadir', 0) }}" min="0" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-red-600 mb-2">Jumlah Alpa (Hari)</label>
                    <input type="number" name="jumlah_alpa" class="w-full px-4 py-3 rounded-xl border border-red-200 focus:ring-2 focus:ring-red-500/20 outline-none" value="{{ old('jumlah_alpa', 0) }}" min="0" required>
                    <p class="text-[10px] text-red-500 mt-2 font-medium">Potongan: Rp 100.000 / hari</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-emerald-600 mb-2">Jumlah Lembur (Jam)</label>
                    <input type="number" name="jumlah_lembur" class="w-full px-4 py-3 rounded-xl border border-emerald-200 focus:ring-2 focus:ring-emerald-500/20 outline-none" value="{{ old('jumlah_lembur', 0) }}" min="0" required>
                    <p class="text-[10px] text-emerald-600 mt-2 font-medium">Tambahan: Rp 50.000 / jam</p>
                </div>
            </div>

            <!-- Bagian 3: Tunjangan & Potongan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-3 uppercase tracking-wider text-xs">Pilih Tunjangan</label>
                    <div class="space-y-2 border border-slate-100 rounded-xl p-4 bg-white">
                        @foreach($tunjangan as $t)
                            <label class="flex items-center gap-3 text-sm text-slate-700 cursor-pointer hover:bg-slate-50 p-2 rounded">
                                <input type="checkbox" name="tunjangan_ids[]" value="{{ $t->id }}" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span>{{ $t->nama_tunjangan }} (Rp {{ number_format($t->jumlah, 0, ',', '.') }})</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-3 uppercase tracking-wider text-xs">Pilih Potongan</label>
                    <div class="space-y-2 border border-slate-100 rounded-xl p-4 bg-white">
                        @foreach($potongan as $p)
                            <label class="flex items-center gap-3 text-sm text-red-700 cursor-pointer hover:bg-red-50 p-2 rounded">
                                <input type="checkbox" name="potongan_ids[]" value="{{ $p->id }}" class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                                <span>{{ $p->nama_potongan }} (Rp {{ number_format($p->jumlah, 0, ',', '.') }})</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Keterangan (Opsional)</label>
                <textarea name="keterangan" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500/20 outline-none" rows="2">{{ old('keterangan') }}</textarea>
            </div>

            <div class="flex gap-3">
                <x-ui.button variant="primary" type="submit">Simpan Transaksi</x-ui.button>
                <x-ui.button variant="secondary" onclick="window.location.href='{{ route('penggajian.index') }}'">Batal</x-ui.button>
            </div>
        </form>
    </div>
</div>
@endsection
