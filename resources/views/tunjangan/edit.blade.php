@extends('layouts.app')
@section('title', 'Edit Tunjangan')

@section('content')
<div class="max-w-2xl mx-auto py-6">
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
        <h2 class="text-xl font-bold text-slate-800 mb-6">Edit Tunjangan</h2>

        <form action="{{ route('tunjangan.update', $tunjangan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Tunjangan</label>
                <input type="text" name="nama_tunjangan" class="w-full px-4 py-3 rounded-xl border {{ $errors->has('nama_tunjangan') ? 'border-red-500' : 'border-slate-300' }} focus:ring-2 focus:ring-blue-500/20 outline-none" value="{{ old('nama_tunjangan', $tunjangan->nama_tunjangan) }}" required>
                @error('nama_tunjangan') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mb-8">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Jumlah</label>
                <input type="number" name="jumlah" class="w-full px-4 py-3 rounded-xl border {{ $errors->has('jumlah') ? 'border-red-500' : 'border-slate-300' }} focus:ring-2 focus:ring-blue-500/20 outline-none" value="{{ old('jumlah', $tunjangan->jumlah) }}" min="0" required>
                @error('jumlah') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3">
                <x-ui.button variant="primary" type="submit">Update</x-ui.button>
                <x-ui.button variant="secondary" onclick="window.location.href='{{ route('tunjangan.index') }}'">Batal</x-ui.button>
            </div>
        </form>
    </div>
</div>
@endsection
