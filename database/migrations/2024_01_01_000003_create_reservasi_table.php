<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel transaksi utama. Kolom status merepresentasikan ALUR PEMBAYARAN
     * (bukan ketersediaan jadwal): Menunggu -> Dikonfirmasi / Dibatalkan.
     * Pembatalan = soft-delete (status berubah, baris tetap ada untuk laporan).
     * Status 'Menunggu' MAUPUN 'Dikonfirmasi' dianggap mengunci slot jadwal;
     * hanya 'Dibatalkan' yang membebaskan slot tersebut kembali.
     */
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('lapangan_id')->constrained('lapangan')->restrictOnDelete();
            $table->date('tanggal_main');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->enum('status', ['Menunggu', 'Dikonfirmasi', 'Dibatalkan'])->default('Menunggu');
            $table->decimal('total_biaya', 10, 2)->default(0);
            $table->timestamps();

            $table->index(['lapangan_id', 'tanggal_main', 'jam_mulai', 'jam_selesai'], 'idx_cek_bentrok');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
