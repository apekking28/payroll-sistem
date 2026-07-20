@extends('layouts.app')
@section('title', 'Tambah Jabatan')

@section('content')
<div class="max-w-2xl mx-auto py-6">
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
        <h2 class="text-xl font-bold text-slate-800 mb-6">Tambah Jabatan Baru</h2>

        <form action="{{ route('jabatan.store') }}" method="POST">
            @csrf
            <!-- Nama Jabatan -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Jabatan</label>
                <input type="text" name="nama_jabatan"
                    class="w-full px-4 py-3 rounded-xl border {{ $errors->has('nama_jabatan') ? 'border-red-500' : 'border-slate-300' }} focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all"
                    value="{{ old('nama_jabatan') }}" required>
                @error('nama_jabatan') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>

            <!-- Gaji Pokok -->
            <div class="mb-8">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Gaji Pokok</label>
                <input type="number" name="gaji_pokok"
                    class="w-full px-4 py-3 rounded-xl border {{ $errors->has('gaji_pokok') ? 'border-red-500' : 'border-slate-300' }} focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all"
                    value="{{ old('gaji_pokok') }}" min="0" required>
                @error('gaji_pokok') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3">
                <x-ui.button variant="primary" type="submit">Simpan</x-ui.button>
                <x-ui.button variant="secondary" onclick="window.location.href='{{ route('jabatan.index') }}'">Batal</x-ui.button>
            </div>
        </form>
    </div>
</div>
@endsection
