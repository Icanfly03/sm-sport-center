<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Menggantikan laporan.php: agregasi jumlah reservasi (dipecah per status
     * Dikonfirmasi/Menunggu) & total pendapatan per lapangan (JOIN + GROUP BY).
     * Pendapatan hanya dihitung dari reservasi berstatus 'Dikonfirmasi'.
     * Filter opsional Bulan/Tahun ditaruh di klausa ON saat LEFT JOIN, agar
     * lapangan tanpa reservasi pada periode terpilih tetap tampil dengan
     * angka 0, bukan hilang dari daftar.
     */
    public function index(Request $request)
    {
        $bulan = $request->query('bulan');
        $tahun = $request->query('tahun');

        $lapangans = Lapangan::query()
            ->leftJoin('reservasi', function ($join) use ($bulan, $tahun) {
                $join->on('reservasi.lapangan_id', '=', 'lapangan.id');
                if ($bulan) {
                    $join->whereRaw('MONTH(reservasi.tanggal_main) = ?', [$bulan]);
                }
                if ($tahun) {
                    $join->whereRaw('YEAR(reservasi.tanggal_main) = ?', [$tahun]);
                }
            })
            ->selectRaw('lapangan.id, lapangan.nama_lapangan, lapangan.jenis')
            ->selectRaw("SUM(CASE WHEN reservasi.status = 'Dikonfirmasi' THEN 1 ELSE 0 END) as jumlah_dikonfirmasi")
            ->selectRaw("SUM(CASE WHEN reservasi.status = 'Menunggu' THEN 1 ELSE 0 END) as jumlah_menunggu")
            ->selectRaw("SUM(CASE WHEN reservasi.status = 'Dikonfirmasi' THEN reservasi.total_biaya ELSE 0 END) as total_pendapatan")
            ->groupBy('lapangan.id', 'lapangan.nama_lapangan', 'lapangan.jenis')
            ->orderBy('lapangan.nama_lapangan')
            ->get();

        $totalDikonfirmasi = $lapangans->sum('jumlah_dikonfirmasi');
        $totalMenunggu = $lapangans->sum('jumlah_menunggu');
        $totalPendapatan = $lapangans->sum('total_pendapatan');

        return view('laporan', compact('lapangans', 'bulan', 'tahun', 'totalDikonfirmasi', 'totalMenunggu', 'totalPendapatan'));
    }
}
