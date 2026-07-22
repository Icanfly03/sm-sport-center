<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menggantikan pengecekan role admin yang dulu ditulis manual di awal
 * laporan.php & konfirmasi_pembayaran.php. Diterapkan sebagai route
 * middleware ('admin') pada seluruh route yang hanya boleh diakses Admin.
 * Mencegah bug lama: "laporan dapat diakses tanpa otorisasi" (akses
 * langsung via URL oleh Pelanggan).
 */
class EnsureIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            abort(403, 'Halaman ini khusus untuk Admin.');
        }

        return $next($request);
    }
}
