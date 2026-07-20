@extends('layouts.app')
@section('title', 'Edit Departemen')

@section('content')
<div class="max-w-2xl mx-auto py-6">
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
        <div class="mb-8">
            <h2 class="text-xl font-bold text-slate-800">Edit Departemen</h2>
            <p class="text-sm text-slate-500">Perbarui informasi departemen yang sudah ada.</p>
        </div>

        <!-- Form action dengan parameter 'departeman' -->
        <form action="{{ route('departemen.update', ['departemen' => $departemen->id]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-8">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Departemen</label>
                <input type="text"
                    name="nama_departemen"
                    class="w-full px-4 py-3 rounded-xl border {{ $errors->has('nama_departemen') ? 'border-red-500 ring-2 ring-red-100' : 'border-slate-300' }} focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all"
                    value="{{ old('nama_departemen', $departemen->nama_departemen) }}"
                    required>

                @error('nama_departemen')
                    <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <x-ui.button variant="primary" type="submit">Update Data</x-ui.button>
                <x-ui.button variant="secondary" onclick="window.location.href='{{ route('departemen.index') }}'">Batal</x-ui.button>
            </div>
        </form>
    </div>
</div>
@endsection
