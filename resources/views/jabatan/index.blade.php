@extends('layouts.app')
@section('title', 'Data Jabatan')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-slate-800">Daftar Jabatan</h2>
        <x-ui.button variant="primary" onclick="window.location.href='{{ route('jabatan.create') }}'">
            Tambah Jabatan
        </x-ui.button>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 uppercase font-bold text-xs tracking-wider">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Nama Jabatan</th>
                    <th class="px-6 py-4">Gaji Pokok</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($jabatan as $key => $j)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-slate-900">{{ $key + 1 }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $j->nama_jabatan }}</td>
                    <td class="px-6 py-4 text-slate-600 font-mono">Rp {{ number_format($j->gaji_pokok, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <x-ui.button variant="warning" size="sm" onclick="window.location.href='{{ route('jabatan.edit', $j->id) }}'">Edit</x-ui.button>
                        <form action="{{ route('jabatan.destroy', $j->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf @method('DELETE')
                            <x-ui.button variant="danger" size="sm" type="submit">Hapus</x-ui.button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-slate-400 italic">Data belum tersedia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
