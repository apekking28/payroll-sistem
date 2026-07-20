@extends('layouts.app')
@section('title', 'Data Pegawai')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Daftar Pegawai</h2>
            <p class="text-sm text-slate-500">Kelola data seluruh karyawan perusahaan.</p>
        </div>
        <x-ui.button variant="primary" onclick="window.location.href='{{ route('pegawai.create') }}'">
            Tambah Pegawai
        </x-ui.button>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase font-bold text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">NIP</th>
                        <th class="px-6 py-4">Nama Pegawai</th>
                        <th class="px-6 py-4">Jabatan</th>
                        <th class="px-6 py-4">Departemen</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pegawai as $key => $p)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-slate-900">{{ $key + 1 }}</td>
                        <td class="px-6 py-4 text-slate-700 font-mono">{{ $p->nip }}</td>
                        <td class="px-6 py-4 text-slate-900 font-semibold">{{ $p->nama_pegawai }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $p->jabatan->nama_jabatan ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $p->departemen->nama_departemen ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase
                                {{ $p->status == 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $p->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-1">
                            <x-ui.button variant="ghost" size="sm" onclick="window.location.href='{{ route('pegawai.show', $p->id) }}'">Detail</x-ui.button>
                            <x-ui.button variant="warning" size="sm" onclick="window.location.href='{{ route('pegawai.edit', $p->id) }}'">Edit</x-ui.button>
                            <form action="{{ route('pegawai.destroy', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <x-ui.button variant="danger" size="sm" type="submit">Hapus</x-ui.button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-slate-400 italic">Data pegawai belum tersedia.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
