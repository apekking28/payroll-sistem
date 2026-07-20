@extends('layouts.app')
@section('title', 'Detail Pegawai')

@section('content')
<div class="max-w-3xl mx-auto py-6">
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <!-- Header -->
        <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <div>
                <h2 class="text-xl font-bold text-slate-800">Informasi Lengkap Karyawan</h2>
                <p class="text-sm text-slate-500">Detail rekam data internal kepegawaian perusahaan.</p>
            </div>
            <div class="flex gap-2">
                <x-ui.button variant="warning" size="sm" onclick="window.location.href='{{ route('pegawai.edit', $pegawai->id) }}'">
                    Edit Data
                </x-ui.button>
                <x-ui.button variant="secondary" size="sm" onclick="window.location.href='{{ route('pegawai.index') }}'">
                    Kembali
                </x-ui.button>
            </div>
        </div>

        <!-- Data List -->
        <div class="p-8">
            <dl class="divide-y divide-slate-100 text-sm">
                <div class="flex py-4">
                    <dt class="w-1/3 text-slate-500 font-medium">NIP</dt>
                    <dd class="font-bold text-slate-900 font-mono">{{ $pegawai->nip }}</dd>
                </div>
                <div class="flex py-4">
                    <dt class="w-1/3 text-slate-500 font-medium">Nama Lengkap</dt>
                    <dd class="font-semibold text-slate-900">{{ $pegawai->nama_pegawai }}</dd>
                </div>
                <div class="flex py-4">
                    <dt class="w-1/3 text-slate-500 font-medium">Jenis Kelamin</dt>
                    <dd class="text-slate-700">{{ $pegawai->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
                </div>
                <div class="flex py-4">
                    <dt class="w-1/3 text-slate-500 font-medium">Jabatan</dt>
                    <dd class="text-slate-800 font-semibold">{{ $pegawai->jabatan->nama_jabatan ?? '-' }}</dd>
                </div>
                <div class="flex py-4">
                    <dt class="w-1/3 text-slate-500 font-medium">Departemen</dt>
                    <dd class="text-slate-700">{{ $pegawai->departemen->nama_departemen ?? '-' }}</dd>
                </div>
                <div class="flex py-4">
                    <dt class="w-1/3 text-slate-500 font-medium">Gaji Pokok Jabatan</dt>
                    <dd class="text-slate-900 font-mono font-bold">Rp {{ number_format($pegawai->jabatan->gaji_pokok ?? 0, 0, ',', '.') }}</dd>
                </div>
                <div class="flex py-4">
                    <dt class="w-1/3 text-slate-500 font-medium">Tanggal Masuk</dt>
                    <dd class="text-slate-700">{{ \Carbon\Carbon::parse($pegawai->tanggal_masuk)->translatedFormat('d F Y') }}</dd>
                </div>
                <div class="flex py-4 items-center">
                    <dt class="w-1/3 text-slate-500 font-medium">Status Keaktifan</dt>
                    <dd>
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $pegawai->status == 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $pegawai->status }}
                        </span>
                    </dd>
                </div>
            </dl>
        </div>
    </div>
</div>
@endsection
