@extends('layouts.app')
@section('title', 'Data Departemen')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-slate-800">Daftar Departemen</h2>
            <x-ui.button variant="primary" onclick="window.location.href='{{ route('departemen.create') }}'">
                Tambah Departemen
            </x-ui.button>
        </div>

        <!-- Tabel -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase font-bold text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nama Departemen</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($departemen as $key => $d)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $key + 1 }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $d->nama_departemen }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <!-- Edit Button -->
                                <x-ui.button variant="warning" size="sm"
                                    onclick="window.location.href='{{ route('departemen.edit', ['departemen' => $d->id]) }}'">
                                    Edit
                                </x-ui.button>

                                <!-- Delete Form -->
                                <form action="{{ route('departemen.destroy', ['departemen' => $d->id]) }}" method="POST"
                                    class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <x-ui.button variant="danger" size="sm" type="submit">Hapus</x-ui.button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-slate-400 italic">Data belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
