@extends('layouts.app')

@section('title', 'Laporan Penggunaan Lapangan')
@section('heading', 'Laporan Penggunaan Lapangan')

@section('content')

<form method="GET" action="{{ route('laporan.index') }}" class="laporan-filter">
    <label style="margin:0;">Bulan:</label>
    <select name="bulan">
        <option value="">Semua Bulan</option>
        @for ($m = 1; $m <= 12; $m++)
            <option value="{{ $m }}" @selected($bulan == $m)>{{ \Illuminate\Support\Carbon::create()->month($m)->translatedFormat('F') }}</option>
        @endfor
    </select>
    <label style="margin:0;">Tahun:</label>
    <select name="tahun">
        <option value="">Semua Tahun</option>
        @for ($y = now()->year - 2; $y <= now()->year + 1; $y++)
            <option value="{{ $y }}" @selected($tahun == $y)>{{ $y }}</option>
        @endfor
    </select>
    <button type="submit" class="btn-primary">Tampilkan</button>
</form>

<div class="laporan-summary">
    Menampilkan periode: <b>{{ $bulan || $tahun ? trim(($bulan ? \Illuminate\Support\Carbon::create()->month($bulan)->translatedFormat('F') : '') . ' ' . $tahun) : 'Semua Waktu' }}</b>
    &nbsp;|&nbsp; Dikonfirmasi: <b>{{ $totalDikonfirmasi }}</b>
    &nbsp;|&nbsp; Menunggu Pembayaran: <b>{{ $totalMenunggu }}</b>
    &nbsp;|&nbsp; Total Pendapatan (dari yang Dikonfirmasi): <b>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</b>
    <br>
    <small style="color:#99a;">Catatan: reservasi berstatus "Dibatalkan" tidak dihitung sama sekali. Pendapatan hanya dihitung dari reservasi yang sudah "Dikonfirmasi" (pembayaran diterima admin).</small>
</div>

<table class="tabel-data">
    <thead>
        <tr>
            <th>Lapangan</th>
            <th>Jenis</th>
            <th>Dikonfirmasi</th>
            <th>Menunggu</th>
            <th>Total Pendapatan</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($lapangans as $l)
            <tr>
                <td>{{ $l->nama_lapangan }}</td>
                <td>{{ $l->jenis }}</td>
                <td>{{ $l->jumlah_dikonfirmasi }}</td>
                <td>{{ $l->jumlah_menunggu }}</td>
                <td>Rp {{ number_format($l->total_pendapatan, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty">Belum ada data lapangan.</td></tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top:16px;">
    <a href="{{ route('dashboard') }}" class="btn-secondary">Kembali</a>
</div>

@endsection
