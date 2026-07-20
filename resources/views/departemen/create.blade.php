@extends('layouts.app')
@section('title', 'Tambah Departemen')

@section('content')
<div class="max-w-2xl mx-auto mt-6">
    <!-- Card Container -->
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">

        <!-- Header Section -->
        <div class="mb-8">
            <h2 class="text-xl font-bold text-slate-800">Tambah Departemen Baru</h2>
            <p class="text-sm text-slate-500">Masukkan nama departemen yang akan ditambahkan ke dalam sistem.</p>
        </div>

        <!-- Form -->
        <form action="{{ route('departemen.store') }}" method="POST">
            @csrf

            <div class="mb-8">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Departemen</label>
                <input type="text" name="nama_departemen"
                    class="w-full px-4 py-3 rounded-xl border {{ $errors->has('nama_departemen') ? 'border-red-500' : 'border-slate-300' }} focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all"
                    placeholder="Contoh: HRD, IT, Marketing"
                    value="{{ old('nama_departemen') }}" required>

                @error('nama_departemen')
                    <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex gap-3">
                <x-ui.button variant="primary" type="submit">
                    Simpan Data
                </x-ui.button>
                <x-ui.button variant="secondary" onclick="window.location.href='{{ route('departemen.index') }}'">
                    Batal
                </x-ui.button>
            </div>
        </form>
    </div>
</div>
@endsection
