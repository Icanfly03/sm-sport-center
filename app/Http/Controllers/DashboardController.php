<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menggantikan index.php: menampilkan daftar reservasi + pencarian (LIKE)
     * berdasarkan nama lapangan atau nama pelanggan. Pelanggan hanya melihat
     * reservasi miliknya sendiri (termasuk saat mencari) — memperbaiki bug
     * lama "kebocoran data lewat pencarian".
     */
    public function index(Request $request)
    {
        $keyword = $request->query('cari');

        $query = \App\Models\Reservasi::with(['lapangan', 'user'])
            ->latest('created_at');

        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->whereHas('lapangan', fn ($lq) => $lq->where('nama_lapangan', 'like', "%{$keyword}%"))
                  ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$keyword}%"));
            });
        }

        $reservasis = $query->paginate(10)->withQueryString();

        return view('dashboard', compact('reservasis', 'keyword'));
    }
}
