<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\RedirectResponse;

class KonfirmasiPembayaranController extends Controller
{
    /**
     * Aksi khusus Admin: mengubah status reservasi dari 'Menunggu' menjadi
     * 'Dikonfirmasi' setelah pelanggan membayar tunai langsung ke admin.
     * Rute ini dilindungi middleware 'admin' (lihat routes/web.php) sehingga
     * Pelanggan tidak punya akses sama sekali ke aksi ini, dicek di sisi
     * server bukan hanya disembunyikan dari tampilan.
     */
    public function __invoke(Reservasi $reservasi): RedirectResponse
    {
        abort_unless($reservasi->status === 'Menunggu', 422, 'Reservasi ini bukan berstatus Menunggu.');

        $reservasi->update(['status' => 'Dikonfirmasi']);

        return redirect()->route('dashboard')->with('status', 'Pembayaran berhasil dikonfirmasi.');
    }
}
