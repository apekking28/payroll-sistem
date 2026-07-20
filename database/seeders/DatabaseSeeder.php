<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Jabatan;
use App\Models\Departemen;
use App\Models\Tunjangan;
use App\Models\Potongan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Akun Admin untuk Login
        User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Administrator LSP',
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'apekking@gmail.com'],
            [
                'name' => 'HRD',
                'password' => Hash::make('apekking'),
            ]
        );

        // 2. Data Dummy Jabatan
        $jabatan1 = Jabatan::firstOrCreate(['nama_jabatan' => 'Manager IT'], ['gaji_pokok' => 15000000]);
        Jabatan::firstOrCreate(['nama_jabatan' => 'Senior Programmer'], ['gaji_pokok' => 10000000]);
        Jabatan::firstOrCreate(['nama_jabatan' => 'Junior Programmer'], ['gaji_pokok' => 6000000]);
        Jabatan::firstOrCreate(['nama_jabatan' => 'Staff Administrasi'], ['gaji_pokok' => 4500000]);

        // 3. Data Dummy Departemen
        $dept1 = Departemen::firstOrCreate(['nama_departemen' => 'Teknologi Informasi']);
        Departemen::firstOrCreate(['nama_departemen' => 'Sumber Daya Manusia']);
        Departemen::firstOrCreate(['nama_departemen' => 'Keuangan']);

        // 4. Data Dummy Tunjangan
        Tunjangan::firstOrCreate(['nama_tunjangan' => 'Tunjangan Transportasi'], ['jumlah' => 500000]);
        Tunjangan::firstOrCreate(['nama_tunjangan' => 'Tunjangan Uang Makan'], ['jumlah' => 750000]);
        Tunjangan::firstOrCreate(['nama_tunjangan' => 'Tunjangan Istri/Suami'], ['jumlah' => 300000]);

        // 5. Data Dummy Potongan
        Potongan::firstOrCreate(['nama_potongan' => 'BPJS Kesehatan'], ['jumlah' => 150000]);
        Potongan::firstOrCreate(['nama_potongan' => 'BPJS Ketenagakerjaan'], ['jumlah' => 100000]);
        Potongan::firstOrCreate(['nama_potongan' => 'Pajak PPh 21'], ['jumlah' => 250000]);

        // 6. Data Dummy Pegawai (Satu contoh saja)
        \App\Models\Pegawai::firstOrCreate(
            ['nip' => '199501012023011001'],
            [
                'nama_pegawai' => 'Budi Santoso',
                'jabatan_id' => $jabatan1->id,
                'departemen_id' => $dept1->id,
                'jenis_kelamin' => 'L',
                'tanggal_masuk' => '2023-01-15',
                'status' => 'aktif',
            ]
        );
    }
}
