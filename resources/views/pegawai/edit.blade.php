@extends('layouts.app')
@section('title', 'Edit Pegawai')

@section('content')
<div class="max-w-4xl mx-auto py-6">
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-800">Edit Data Pegawai</h2>
            <p class="text-sm text-slate-500">Perbarui informasi karyawan yang diperlukan di bawah ini.</p>
        </div>

        <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- NIP -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">NIP</label>
                    <input type="text" name="nip" class="w-full px-4 py-3 rounded-xl border {{ $errors->has('nip') ? 'border-red-500' : 'border-slate-300' }} focus:ring-2 focus:ring-blue-500/20 outline-none" value="{{ old('nip', $pegawai->nip) }}" required>
                    @error('nip') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Nama Pegawai -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Pegawai</label>
                    <input type="text" name="nama_pegawai" class="w-full px-4 py-3 rounded-xl border {{ $errors->has('nama_pegawai') ? 'border-red-500' : 'border-slate-300' }} focus:ring-2 focus:ring-blue-500/20 outline-none" value="{{ old('nama_pegawai', $pegawai->nama_pegawai) }}" required>
                    @error('nama_pegawai') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Jabatan -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Jabatan</label>
                    <select name="jabatan_id" class="w-full px-4 py-3 rounded-xl border {{ $errors->has('jabatan_id') ? 'border-red-500' : 'border-slate-300' }} focus:ring-2 focus:ring-blue-500/20 outline-none bg-white" required>
                        @foreach($jabatan as $j)
                            <option value="{{ $j->id }}" {{ old('jabatan_id', $pegawai->jabatan_id) == $j->id ? 'selected' : '' }}>{{ $j->nama_jabatan }}</option>
                        @endforeach
                    </select>
                    @error('jabatan_id') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Departemen -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Departemen</label>
                    <select name="departemen_id" class="w-full px-4 py-3 rounded-xl border {{ $errors->has('departemen_id') ? 'border-red-500' : 'border-slate-300' }} focus:ring-2 focus:ring-blue-500/20 outline-none bg-white" required>
                        @foreach($departemen as $d)
                            <option value="{{ $d->id }}" {{ old('departemen_id', $pegawai->departemen_id) == $d->id ? 'selected' : '' }}>{{ $d->nama_departemen }}</option>
                        @endforeach
                    </select>
                    @error('departemen_id') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full px-4 py-3 rounded-xl border {{ $errors->has('jenis_kelamin') ? 'border-red-500' : 'border-slate-300' }} focus:ring-2 focus:ring-blue-500/20 outline-none bg-white" required>
                        <option value="L" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Tanggal Masuk -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="w-full px-4 py-3 rounded-xl border {{ $errors->has('tanggal_masuk') ? 'border-red-500' : 'border-slate-300' }} focus:ring-2 focus:ring-blue-500/20 outline-none" value="{{ old('tanggal_masuk', $pegawai->tanggal_masuk) }}" required>
                    @error('tanggal_masuk') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Status -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-3 rounded-xl border {{ $errors->has('status') ? 'border-red-500' : 'border-slate-300' }} focus:ring-2 focus:ring-blue-500/20 outline-none bg-white" required>
                        <option value="aktif" {{ old('status', $pegawai->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $pegawai->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-8 flex gap-3">
                <x-ui.button variant="primary" type="submit">Update Data</x-ui.button>
                <x-ui.button variant="secondary" onclick="window.location.href='{{ route('pegawai.index') }}'">Batal</x-ui.button>
            </div>
        </form>
    </div>
</div>
@endsection
