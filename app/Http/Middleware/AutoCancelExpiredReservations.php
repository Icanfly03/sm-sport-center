<?php

namespace App\Http\Middleware;

use App\Models\Reservasi;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menjalankan Reservasi::batalkanOtomatisMenungguKedaluwarsa() di setiap
 * request halaman yang sudah login. Ini menggantikan peran cekLogin($pdo)
 * pada versi PHP native sebelumnya: tanpa cron job/scheduler terpisah,
 * reservasi berstatus 'Menunggu' yang sudah > 2 jam otomatis dibatalkan
 * begitu ada siapa pun (bukan harus pemiliknya) yang membuka sistem.
 *
 * Didaftarkan sebagai middleware pada grup route 'auth' (lihat routes/web.php).
 *
 * Catatan: pada deployment produksi dengan trafik tinggi, pertimbangkan
 * memindahkan ini ke Laravel Task Scheduling (Console\Kernel::schedule)
 * yang berjalan tiap menit via cron, agar tidak bergantung pada request.
 */
class AutoCancelExpiredReservations
{
    public function handle(Request $request, Closure $next): Response
    {
        Reservasi::batalkanOtomatisMenungguKedaluwarsa();

        return $next($request);
    }
}
