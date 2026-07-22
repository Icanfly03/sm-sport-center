@extends('layouts.app')

@section('title', 'Daftar Reservasi')
@section('heading', 'Daftar Reservasi')

@section('content')

<div class="toolbar">
    <form method="GET" action="{{ route('dashboard') }}" class="search-form">
        <input type="text" name="cari" value="{{ $keyword }}" placeholder="Cari lapangan / nama pelanggan...">
        <button type="submit" class="btn-secondary">Cari</button>
    </form>
    <a href="{{ route('reservasi.create') }}" class="btn-primary">+ Tambah Reservasi</a>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('laporan.index') }}" class="btn-secondary">Laporan Penggunaan</a>
    @endif
</div>

<table class="tabel-data">
    <thead>
        <tr>
            <th>#</th>
            <th>Lapangan</th>
            <th>Pelanggan</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Biaya</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($reservasis as $r)
            <tr>
                <td>{{ $loop->iteration + ($reservasis->currentPage() - 1) * $reservasis->perPage() }}</td>
                <td>{{ $r->lapangan->nama_lapangan }} ({{ $r->lapangan->jenis }})</td>
                <td>{{ $r->user->name }}</td>
                <td>{{ \Illuminate\Support\Carbon::parse($r->tanggal_main)->format('Y-m-d') }}</td>
                <td>{{ substr($r->jam_mulai, 0, 5) }} - {{ substr($r->jam_selesai, 0, 5) }}</td>
                <td>Rp {{ number_format($r->total_biaya, 0, ',', '.') }}</td>
                <td><span class="badge badge-{{ strtolower($r->status) }}">{{ $r->status }}</span></td>
                <td>
                    @if ($r->status === 'Dibatalkan')
                        -
                    @else
                        @if ($r->status === 'Menunggu' && auth()->user()->isAdmin())
                            <a href="{{ route('reservasi.edit', $r) }}">Edit</a>
                        @endif

                        @if (auth()->user()->isAdmin() && $r->status === 'Menunggu')
                            |
                            <form method="POST" action="{{ route('reservasi.konfirmasi', $r) }}" class="inline-form">
                                @csrf
                                <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">Konfirmasi</a>
                            </form>
                        @endif

                        @if ($r->status === 'Menunggu' && (auth()->user()->isAdmin() || $r->user_id === auth()->id()))
                            @if (auth()->user()->isAdmin())
                                |
                            @endif
                            <form method="POST" action="{{ route('reservasi.destroy', $r) }}" class="inline-form" onsubmit="return confirm('Batalkan reservasi ini?');">
                                @csrf
                                @method('DELETE')
                                <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">Batalkan</a>
                            </form>
                        @endif
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="empty">Belum ada data reservasi.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="pagination">
    {{ $reservasis->links() }}
</div>

@endsection
