<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';

    protected $fillable = [
        'user_id',
        'lapangan_id',
        'tanggal_main',
        'jam_mulai',
        'jam_selesai',
        'status',
        'total_biaya',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_main' => 'date',
            'total_biaya' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class);
    }

    /**
     * Daftar jam operasional (per jam penuh, tanpa menit): 06:00 s.d. 22:00.
     */
    public static function jamOperasionalList(): array
    {
        $jam = [];
        for ($h = 6; $h <= 22; $h++) {
            $jam[] = sprintf('%02d:00', $h);
        }
        return $jam;
    }

    /**
     * cekBentrokJadwal() — inti pencegahan double booking.
     *
     * Mencari baris reservasi pada lapangan & tanggal yang sama dengan
     * status != 'Dibatalkan' (baik 'Menunggu' maupun 'Dikonfirmasi' dianggap
     * mengunci slot), lalu memakai overlap interval check:
     * (jam_mulai_lama < jam_selesai_baru) DAN (jam_selesai_lama > jam_mulai_baru).
     *
     * @param  int         $lapanganId
     * @param  string      $tanggal      format Y-m-d
     * @param  string      $jamMulai     format H:i
     * @param  string      $jamSelesai   format H:i
     * @param  int|null    $excludeId    id_reservasi yang dikecualikan (dipakai saat edit)
     * @return bool        true jika BENTROK
     */
    public static function cekBentrokJadwal(int $lapanganId, string $tanggal, string $jamMulai, string $jamSelesai, ?int $excludeId = null): bool
    {
        return static::where('lapangan_id', $lapanganId)
            ->where('tanggal_main', $tanggal)
            ->where('status', '!=', 'Dibatalkan')
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->exists();
    }

    /**
     * hitungBiaya() — durasi (jam) x harga_per_jam lapangan.
     */
    public static function hitungBiaya(string $jamMulai, string $jamSelesai, float $hargaPerJam): float
    {
        $mulai = Carbon::createFromFormat('H:i', substr($jamMulai, 0, 5));
        $selesai = Carbon::createFromFormat('H:i', substr($jamSelesai, 0, 5));
        $durasiJam = $selesai->diffInMinutes($mulai) / 60;

        return round($durasiJam * $hargaPerJam, 2);
    }

    /**
     * Peta ketersediaan jam untuk 1 lapangan pada 1 tanggal, dipakai oleh
     * grid "Jam Tersedia" di form Buat Reservasi (AJAX).
     * Sebuah slot jam dianggap TERISI jika beririsan dengan reservasi
     * manapun yang statusnya bukan 'Dibatalkan'.
     *
     * @return array<int, array{jam: string, terisi: bool}>
     */
    public static function petaKetersediaan(int $lapanganId, string $tanggal, ?int $excludeId = null): array
    {
        $reservasiAktif = static::where('lapangan_id', $lapanganId)
            ->where('tanggal_main', $tanggal)
            ->where('status', '!=', 'Dibatalkan')
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->get(['jam_mulai', 'jam_selesai']);

        return collect(self::jamOperasionalList())->map(function ($jam) use ($reservasiAktif) {
            $jamAkhirSlot = sprintf('%02d:00', ((int) substr($jam, 0, 2)) + 1);

            $terisi = $reservasiAktif->contains(function ($r) use ($jam, $jamAkhirSlot) {
                return substr($r->jam_mulai, 0, 5) < $jamAkhirSlot && substr($r->jam_selesai, 0, 5) > $jam;
            });

            return ['jam' => $jam, 'terisi' => $terisi];
        })->values()->all();
    }

    /**
     * batalkanOtomatisMenungguKedaluwarsa() — mengubah status reservasi dari
     * 'Menunggu' menjadi 'Dibatalkan' secara otomatis apabila sudah lebih dari
     * 2 jam sejak dibuat (created_at) dan belum dikonfirmasi admin.
     * Dipanggil dari middleware AutoCancelExpiredReservations di setiap
     * request halaman yang sudah login (tidak perlu cron job terpisah).
     */
    public static function batalkanOtomatisMenungguKedaluwarsa(int $batasJam = 2): int
    {
        return static::where('status', 'Menunggu')
            ->where('created_at', '<=', Carbon::now()->subHours($batasJam))
            ->update(['status' => 'Dibatalkan']);
    }
}
