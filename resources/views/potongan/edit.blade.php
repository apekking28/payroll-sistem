@extends('layouts.app')
@section('title', 'Edit Potongan')

@section('content')
<div class="max-w-2xl mx-auto py-6">
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
        <h2 class="text-xl font-bold text-slate-800 mb-6">Edit Potongan</h2>

        <form action="{{ route('potongan.update', $potongan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Potongan</label>
                <input type="text" name="nama_potongan" class="w-full px-4 py-3 rounded-xl border {{ $errors->has('nama_potongan') ? 'border-red-500' : 'border-slate-300' }} focus:ring-2 focus:ring-blue-500/20 outline-none transition-all" value="{{ old('nama_potongan', $potongan->nama_potongan) }}" required>
                @error('nama_potongan') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mb-8">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Jumlah</label>
                <input type="number" name="jumlah" class="w-full px-4 py-3 rounded-xl border {{ $errors->has('jumlah') ? 'border-red-500' : 'border-slate-300' }} focus:ring-2 focus:ring-blue-500/20 outline-none transition-all" value="{{ old('jumlah', $potongan->jumlah) }}" min="0" required>
                @error('jumlah') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3">
                <x-ui.button variant="primary" type="submit">Update</x-ui.button>
                <x-ui.button variant="secondary" onclick="window.location.href='{{ route('potongan.index') }}'">Batal</x-ui.button>
            </div>
        </form>
    </div>
</div>
@endsection
