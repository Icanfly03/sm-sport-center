<?php

namespace Database\Seeders;

use App\Models\Lapangan;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ------------------------------------------------------------------
        // DATA MASTER: LAPANGAN
        // ------------------------------------------------------------------
        $futsalA = Lapangan::create(['nama_lapangan' => 'Futsal A', 'jenis' => 'Futsal', 'harga_per_jam' => 150000, 'status' => 'Aktif']);
        Lapangan::create(['nama_lapangan' => 'Futsal B', 'jenis' => 'Futsal', 'harga_per_jam' => 150000, 'status' => 'Aktif']);
        $badminton1 = Lapangan::create(['nama_lapangan' => 'Badminton 1', 'jenis' => 'Badminton', 'harga_per_jam' => 60000, 'status' => 'Aktif']);
        Lapangan::create(['nama_lapangan' => 'Badminton 2', 'jenis' => 'Badminton', 'harga_per_jam' => 60000, 'status' => 'Aktif']);
        Lapangan::create(['nama_lapangan' => 'Badminton 3', 'jenis' => 'Badminton', 'harga_per_jam' => 60000, 'status' => 'Aktif']);

        // ------------------------------------------------------------------
        // AKUN DEMO (password ASLI, bisa langsung dipakai login)
        // ------------------------------------------------------------------
        $admin = User::create([
            'name' => 'Administrator SM Sport Center',
            'email' => 'admin@smsportcenter.test',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'no_hp' => null,
        ]);

        $andi = User::create([
            'name' => 'Andi Saputra',
            'email' => 'andi@mail.com',
            'password' => Hash::make('andi123'),
            'role' => 'pelanggan',
            'no_hp' => '081234567801',
        ]);

        $budi = User::create([
            'name' => 'Budi Hartono',
            'email' => 'budi@mail.com',
            'password' => Hash::make('budi123'),
            'role' => 'pelanggan',
            'no_hp' => '081234567802',
        ]);

        User::create([
            'name' => 'Citra Lestari',
            'email' => 'citra@mail.com',
            'password' => Hash::make('citra123'),
            'role' => 'pelanggan',
            'no_hp' => '081234567803',
        ]);

        // ------------------------------------------------------------------
        // DATA RESERVASI CONTOH (untuk pengujian validasi bentrok & status)
        // ------------------------------------------------------------------
        Reservasi::create([
            'user_id' => $andi->id,
            'lapangan_id' => $futsalA->id,
            'tanggal_main' => now()->addDay()->toDateString(),
            'jam_mulai' => '10:00',
            'jam_selesai' => '11:00',
            'status' => 'Dikonfirmasi',
            'total_biaya' => 150000,
        ]);

        Reservasi::create([
            'user_id' => $budi->id,
            'lapangan_id' => $badminton1->id,
            'tanggal_main' => now()->addDay()->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '10:00',
            'status' => 'Menunggu',
            'total_biaya' => 60000,
        ]);
    }
}
