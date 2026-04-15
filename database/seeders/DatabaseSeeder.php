<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile; // Pastikan model Profile di-import
use App\Models\KategoriGangguan; // Pastikan model ini di-import
use App\Models\KategoriPelanggan; // Pastikan model ini di-import
use App\Models\maintenance_profiles;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ==========================================
        // --- Master Data Kategori ---
        // ==========================================

        // 1. Kategori Pelanggan
        $kategoriPelanggans = [
            ['nama_kategori' => 'Personal'],
            ['nama_kategori' => 'Perusahaan'],
            ['nama_kategori' => 'VIP'],
            ['nama_kategori' => 'Pemerintah'],
        ];

        foreach ($kategoriPelanggans as $kp) {
            KategoriPelanggan::create($kp);
        }

        // 2. Kategori Gangguan
        $kategoriGangguans = [
            [
                'nama_gangguan' => 'Gangguan Jaringan',
                'deskripsi' => 'Masalah koneksi internet, jaringan putus, atau WiFi lambat.'
            ],
            [
                'nama_gangguan' => 'Gangguan Sistem',
                'deskripsi' => 'Server down, website tidak bisa diakses, atau database error.'
            ],
            [
                'nama_gangguan' => 'Gangguan Hardware',
                'deskripsi' => 'Kerusakan fisik perangkat komputer, printer, atau router mati.'
            ],
            [
                'nama_gangguan' => 'Gangguan Software',
                'deskripsi' => 'Aplikasi error, gagal memuat halaman, bug, atau crash.'
            ],
            [
                'nama_gangguan' => 'Akses & Akun',
                'deskripsi' => 'Lupa password, akun terkunci, atau tidak bisa login.'
            ],
        ];

        foreach ($kategoriGangguans as $kg) {
            KategoriGangguan::create($kg);
        }

        // ==========================================
        // --- Akun Pengguna (Users) ---
        // ==========================================

        // --- Admin Account ---
        User::create([
            'name' => 'Admin Utama',
            'role' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
        ]);

        // --- User Account ---
        $userBiasa = User::create([
            'name' => 'User Biasa',
            'role' => 'user',
            'email' => 'user@gmail.com',
            'password' => Hash::make('password'),
        ]);

        // Buatkan profile untuk User Biasa agar bisa digunakan testing ML
        Profile::create([
            'user_id' => $userBiasa->id,
            'kategori_pelanggan_id' => 2, // Mengarah ke ID 2 (Perusahaan)
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Testing User No. 1'
        ]);

        // ==========================================
        // --- Maintenance / Teknisi Accounts ---
        // ==========================================

        // 1. Teknisi Senior
        $teknisiSenior = User::create([
            'name' => 'Budi (Teknisi Senior)',
            'role' => 'maintenance',
            'email' => 'senior@gmail.com',
            'password' => Hash::make('password'),
        ]);

        maintenance_profiles::create([
            'user_id' => $teknisiSenior->id,
            'level_pengalaman' => 'Senior',
            'status_ketersediaan' => 'Tersedia',
            'tanggal_bergabung' => Carbon::now()->subYears(4),
            'tiket_aktif_saat_ini' => 0,
        ]);

        // 2. Teknisi Middle
        $teknisiMiddle = User::create([
            'name' => 'Andi (Teknisi Middle)',
            'role' => 'maintenance',
            'email' => 'middle@gmail.com',
            'password' => Hash::make('password'),
        ]);

        maintenance_profiles::create([
            'user_id' => $teknisiMiddle->id,
            'level_pengalaman' => 'Middle',
            'status_ketersediaan' => 'Tersedia',
            'tanggal_bergabung' => Carbon::now()->subYears(2),
            'tiket_aktif_saat_ini' => 0,
        ]);

        // 3. Teknisi Junior
        $teknisiJunior = User::create([
            'name' => 'Citra (Teknisi Junior)',
            'role' => 'maintenance',
            'email' => 'junior@gmail.com',
            'password' => Hash::make('password'),
        ]);

        maintenance_profiles::create([
            'user_id' => $teknisiJunior->id,
            'level_pengalaman' => 'Junior',
            'status_ketersediaan' => 'Tersedia',
            'tanggal_bergabung' => Carbon::now()->subMonths(6),
            'tiket_aktif_saat_ini' => 0,
        ]);

        // 4. Teknisi Expert (Sedang Sibuk untuk testing)
        $teknisiExpert = User::create([
            'name' => 'Dimas (Teknisi Expert)',
            'role' => 'maintenance',
            'email' => 'expert@gmail.com',
            'password' => Hash::make('password'),
        ]);

        maintenance_profiles::create([
            'user_id' => $teknisiExpert->id,
            'level_pengalaman' => 'Expert',
            'status_ketersediaan' => 'Sibuk',
            'tanggal_bergabung' => Carbon::now()->subYears(7),
            'tiket_aktif_saat_ini' => 3,
        ]);
    }
}
