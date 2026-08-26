# Sistem Penggajian Modern (Payroll System)

Aplikasi web manajemen penggajian karyawan (*payroll system*) berbasis Dashboard Administrator yang dirancang untuk mempermudah pengelolaan data pegawai, komponen gaji (tunjangan & potongan), proses kalkulasi gaji bulanan, serta pembuatan laporan dan slip gaji.

---

## 🚀 Fitur Utama

Sistem ini terbagi menjadi beberapa modul utama yang dapat diakses melalui sidebar navigation:

### 1. Dashboard Overview
* **Statistik Realtime**: Menampilkan total pegawai, jenis jabatan, jumlah departemen, serta total gaji yang telah diproses pada bulan berjalan.
* **Quick Actions**: Navigasi cepat untuk langsung membuat transaksi penggajian baru atau mengelola data pegawai.

### 2. Kelola Master Data
* **Data Jabatan**: Pengelolaan daftar jabatan beserta alokasi Gaji Pokok (misal: *Staff Administrasi, Junior Programmer, Senior Programmer, Manager IT*).
* **Data Departemen**: Pengelolaan divisi/departemen dalam perusahaan (misal: *Keuangan, HRD, Teknologi Informasi*).
* **Data Pegawai**: Manajemen data karyawan lengkap dengan NIP, Nama, Jabatan, Departemen, dan Status Keaktifan (*Active/Inactive*).
* **Data Tunjangan**: Pengaturan komponen penambah gaji (misal: *Tunjangan Transportasi, Uang Makan, Tunjangan Istri/Suami*).
* **Data Potongan**: Pengaturan komponen pengurang gaji (misal: *Pajak PPh 21, BPJS Kesehatan, BPJS Ketenagakerjaan*).

### 3. Transaksi & Penggajian
* **Penggajian**: Rekapitulasi transaksi gaji pegawai per periode bulanan secara otomatis.
* **Cetak Slip Gaji**: Fitur pembuatan dan pencetakan dokumen Slip Gaji individual secara rapi yang merinci total penghasilan dan potongan.

### 4. Laporan & Filtering
* **Laporan Penggajian**: Rekapitulasi total pengeluaran gaji bulanan/tahunan berdasarkan kehadiran (hadir, lembur, alpa), akumulasi tunjangan, serta potongan.
* **Fitur Filter & Cetak**: Filter rekap berdasarkan Bulan dan Tahun serta opsi cetak laporan fisik.

---

## 📷 Tangkapan Layar Aplikasi (Screenshots)

### 1. Dashboard Overview
<img width="700" height="300" alt="Screenshot 2026-08-26 212300" src="https://github.com/user-attachments/assets/c601e7f8-ad88-4d99-b833-5266d5090b7e" />


### 2. Kelola Master Data
| Master Data Jabatan | Master Data Departemen |
|:---:|:---:|
| <img width="500" height="300" alt="Screenshot 2026-08-26 212307" src="https://github.com/user-attachments/assets/d65b1e8b-c777-42eb-9c9e-7507897aad26" /> | <img width="500" height="300" alt="Screenshot 2026-08-26 212313" src="https://github.com/user-attachments/assets/9ce56b36-db4d-4150-b8e3-8548eb741e60" />
 |

| Master Data Pegawai | Component Tunjangan & Potongan |
|:---:|:---:|
| <img width="500" height="300" alt="Screenshot 2026-08-26 212322" src="https://github.com/user-attachments/assets/e803bec0-9c93-42c4-ab67-f732102d6a61" /> |  <img width="500" height="300" alt="Screenshot 2026-08-26 212329" src="https://github.com/user-attachments/assets/7370125b-e275-4a7d-abde-a17c29a04700" /> |

## 🛠️ Tech Stack & Persyaratan Sistem

### Environment Requirements
* **PHP**: `>= 8.1`
* **Framework**: `Laravel 10.x`
* **Authentication**: `Laravel Sanctum 3.2`
* **HTTP Client**: `Guzzle 7.2`
* **Database**: MySQL / PostgreSQL

### Developer Tools & Testing
* **Code Formatting**: `Laravel Pint 1.0`
* **Testing Framework**: `PHPUnit 10.0`
* **Mocking & Debugging**: `Mockery 1.4`, `Laravel Ignition 2.0`, `FakerPHP 1.9`

---

## ⚙️ Cara Instalasi & Penggunaan (Local Development)

Ikuti langkah-langkah berikut untuk menjalankan proyek di lingkungan lokal:

### 1. Clone Repository
```bash
git clone https://github.com/username/payroll-system.git
cd payroll-system
```

### 2. Install Dependency
Jalankan Composer untuk mengunduh seluruh dependensi backend:
```bash
composer install
```

### 3. Setup Environment File
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka file `.env` dan sesuaikan konfigurasi koneksi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=payroll_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Run Database Migration & Seeder
Jalankan migrasi tabel beserta data awal (seeder):
```bash
php artisan migrate --seed
```

### 6. Jalankan Local Development Server
```bash
php artisan serve
```
Aplikasi sekarang dapat diakses melalui peramban web di `http://127.0.0.1:8000`.

---


## 🔒 Security & Otorisasi

* **Laravel Sanctum**: Sistem manajemen token & sesi autentikasi yang aman.
* **Role-Based Access Control (RBAC)**: Proteksi level akses sehingga hanya administrator berwenang yang dapat melakukan manipulasi data master dan transaksi.
* **Proteksi Bawaan**: Kebijakan pencegahan otomatis terhadap *SQL Injection*, *Cross-Site Scripting (XSS)*, dan *CSRF attacks*.

---

## 📝 Lisensi

Aplikasi ini berlisensi **MIT License**. Bebas dikembangkan lebih lanjut untuk kebutuhan internal perusahaan, bahan uji kompetensi, maupun dokumentasi portofolio.
