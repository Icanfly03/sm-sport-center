<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReservasiController extends Controller
{
    /**
     * Form Buat Reservasi. Admin mendapat dropdown pilih pelanggan;
     * Pelanggan otomatis memakai akun sendiri (sama seperti versi awal,
     * setelah perbaikan bug "Admin gagal membuat reservasi").
     */
    public function create(Request $request)
    {
        $lapangans = Lapangan::aktif()->orderBy('nama_lapangan')->get();
        $pelanggans = $request->user()->isAdmin()
            ? User::where('role', 'pelanggan')->orderBy('name')->get()
            : collect();

        $jamList = Reservasi::jamOperasionalList();

        return view('reservasi.create', compact('lapangans', 'pelanggans', 'jamList'));
    }

    /**
     * store() — memanggil cekBentrokJadwal() sebelum menyimpan (validasi wajib,
     * tidak boleh diloloskan hanya karena divalidasi di sisi klien).
     * Reservasi baru selalu berstatus 'Menunggu'; akan dibatalkan otomatis
     * oleh AutoCancelExpiredReservations jika belum dikonfirmasi admin dalam 2 jam.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'lapangan_id' => ['required', 'exists:lapangan,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'tanggal_main' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ]);

        // Admin memilih pelanggan dari dropdown; Pelanggan otomatis memakai akun sendiri.
        $userId = $request->user()->isAdmin()
            ? $request->validate(['user_id' => ['required', 'exists:users,id']])['user_id']
            : $request->user()->id;

        if (Reservasi::cekBentrokJadwal($data['lapangan_id'], $data['tanggal_main'], $data['jam_mulai'], $data['jam_selesai'])) {
            return back()->withInput()->withErrors(['jam_mulai' => 'Jadwal bentrok! Lapangan sudah dipesan pada rentang waktu tersebut.']);
        }

        $lapangan = Lapangan::findOrFail($data['lapangan_id']);
        $totalBiaya = Reservasi::hitungBiaya($data['jam_mulai'], $data['jam_selesai'], (float) $lapangan->harga_per_jam);

        Reservasi::create([
            'user_id' => $userId,
            'lapangan_id' => $data['lapangan_id'],
            'tanggal_main' => $data['tanggal_main'],
            'jam_mulai' => $data['jam_mulai'],
            'jam_selesai' => $data['jam_selesai'],
            'status' => 'Menunggu',
            'total_biaya' => $totalBiaya,
        ]);

        return redirect()->route('dashboard')->with('status',
            'Reservasi berhasil disimpan. Segera urus pembayaran dan konfirmasikan ke admin dalam waktu 2 jam, jika tidak reservasi akan dibatalkan otomatis.'
        );
    }

    /**
     * Form edit. Pelanggan hanya boleh mengedit reservasi miliknya sendiri
     * dan hanya selagi status masih 'Menunggu' — Admin boleh mengedit semua,
     * status apa pun. Ini memperbaiki bug lama "IDOR pada edit reservasi".
     */
    public function edit(Request $request, Reservasi $reservasi)
    {
        $this->authorizeAkses($request, $reservasi, untukEdit: true);

        $lapangans = Lapangan::aktif()->orderBy('nama_lapangan')->get();
        $jamList = Reservasi::jamOperasionalList();

        return view('reservasi.edit', compact('reservasi', 'lapangans', 'jamList'));
    }

    public function update(Request $request, Reservasi $reservasi): RedirectResponse
    {
        $this->authorizeAkses($request, $reservasi, untukEdit: true);

        $data = $request->validate([
            'lapangan_id' => ['required', 'exists:lapangan,id'],
            'tanggal_main' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ]);

        // exclude_id: data yang sedang diedit tidak dianggap bentrok dengan dirinya sendiri.
        if (Reservasi::cekBentrokJadwal($data['lapangan_id'], $data['tanggal_main'], $data['jam_mulai'], $data['jam_selesai'], $reservasi->id)) {
            return back()->withInput()->withErrors(['jam_mulai' => 'Jadwal bentrok! Lapangan sudah dipesan pada rentang waktu tersebut.']);
        }

        $lapangan = Lapangan::findOrFail($data['lapangan_id']);
        $data['total_biaya'] = Reservasi::hitungBiaya($data['jam_mulai'], $data['jam_selesai'], (float) $lapangan->harga_per_jam);

        $reservasi->update($data);

        return redirect()->route('dashboard')->with('status', 'Perubahan reservasi berhasil disimpan.');
    }

    /**
     * "Hapus" = soft-delete (status -> Dibatalkan), baris tetap ada agar
     * riwayat transaksi tidak hilang dari laporan.php. Memperbaiki bug lama
     * "IDOR pada hapus reservasi".
     */
    public function destroy(Request $request, Reservasi $reservasi): RedirectResponse
    {
        $this->authorizeAkses($request, $reservasi, untukEdit: true);

        $reservasi->update(['status' => 'Dibatalkan']);

        return redirect()->route('dashboard')->with('status', 'Reservasi berhasil dibatalkan.');
    }

    /**
     * Endpoint AJAX untuk grid "Jam Tersedia" pada form Buat Reservasi /
     * Edit Reservasi. Dipanggil dari resources/js tiap kali Lapangan atau
     * Tanggal Main berubah. Menggantikan halaman ketersediaan.php yang
     * terpisah pada versi PHP native — kini datanya langsung menyatu ke
     * dalam form pemesanan.
     */
    public function ketersediaan(Request $request): JsonResponse
    {
        $data = $request->validate([
            'lapangan_id' => ['required', 'exists:lapangan,id'],
            'tanggal' => ['required', 'date'],
            'exclude_id' => ['nullable', 'integer'],
        ]);

        $peta = Reservasi::petaKetersediaan((int) $data['lapangan_id'], $data['tanggal'], $data['exclude_id'] ?? null);

        return response()->json(['jam' => $peta]);
    }

    /**
     * Pengecekan kepemilikan data (dipakai oleh edit/update/destroy).
     * Pelanggan: hanya boleh untuk miliknya sendiri, dan (untuk edit/hapus)
     * hanya selagi status masih 'Menunggu'. Admin: selalu diizinkan.
     */
    private function authorizeAkses(Request $request, Reservasi $reservasi, bool $untukEdit = false): void
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return;
        }

        abort_if($reservasi->user_id !== $user->id, 403, 'Anda tidak berhak mengakses reservasi ini.');

        if ($untukEdit) {
            abort_if($reservasi->status !== 'Menunggu', 403, 'Reservasi ini sudah tidak bisa diubah/dibatalkan (status bukan Menunggu).');
        }
    }
}
