@extends('layouts.app')

@section('title', 'Buat Reservasi')
@section('heading', 'Buat Reservasi')

@section('content')

<div class="form-card">
    <form method="POST" action="{{ route('reservasi.store') }}" data-reservasi-form data-ketersediaan-url="{{ route('reservasi.ketersediaan') }}">
        @csrf

        @if (auth()->user()->isAdmin())
            <label for="user_id">Pelanggan</label>
            <select id="user_id" name="user_id" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach ($pelanggans as $p)
                    <option value="{{ $p->id }}" @selected(old('user_id') == $p->id)>{{ $p->name }}</option>
                @endforeach
            </select>
        @endif

        <label for="lapangan_id">Lapangan</label>

        <select id="lapangan_id" name="lapangan_id" required>
            <option value="">-- Pilih Lapangan --</option>

            @foreach ($lapangans as $l)
                <option value="{{ $l->id }}"
                        @selected(old('lapangan_id') == $l->id)>
                    {{ $l->nama_lapangan }} - Rp{{ number_format($l->harga_per_jam,0,',','.') }}/jam
                </option>
            @endforeach
        </select>

        <div class="preview-lapangan">
            <img id="previewLapangan"
                src="{{ asset('images/default.png') }}"
                alt="Preview Lapangan">
        </div>

        <label for="tanggal_main">Tanggal Main</label>
        <input type="date" id="tanggal_main" name="tanggal_main" value="{{ old('tanggal_main', now()->toDateString()) }}" min="{{ now()->toDateString() }}" required>

        <div class="jam-tersedia-label">
            Jam Tersedia <span class="jam-tersedia-hint">(merah = sudah terisi)</span>
        </div>
        <div class="grid-jam" data-grid-jam>
            <p class="empty" style="padding:10px 0;">Memuat...</p>
        </div>

        <div class="row-2col" style="margin-top:16px;">
            <div>
                <label for="jam_mulai">Jam Mulai</label>
                <select id="jam_mulai" name="jam_mulai" required>
                    <option value="">-- Pilih Jam --</option>
                    @foreach ($jamList as $jam)
                        <option value="{{ $jam }}" @selected(old('jam_mulai') == $jam)>{{ $jam }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="jam_selesai">Jam Selesai</label>
                <select id="jam_selesai" name="jam_selesai" required>
                    <option value="">-- Pilih Jam --</option>
                    @foreach ($jamList as $jam)
                        <option value="{{ $jam }}" @selected(old('jam_selesai') == $jam)>{{ $jam }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <p style="color:#889; font-size:13px; margin-top:14px;">
            ⏰ Setelah reservasi disimpan, status akan "Menunggu" pembayaran.
            Jika belum dibayar &amp; dikonfirmasi admin dalam waktu <b>2 jam</b>,
            reservasi akan <b>dibatalkan otomatis</b>.
        </p>

        <div style="margin-top:10px;">
            <button type="submit">Simpan Reservasi</button>
            <a href="{{ route('dashboard') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const select = document.getElementById('lapangan_id');
    const img = document.getElementById('previewLapangan');

    function ubahGambar() {

        const text = select.options[select.selectedIndex].text.toLowerCase();

        if (text.includes('badminton')) {
            img.src = "{{ asset('images/badminton.png') }}";
        }
        else if (text.includes('futsal')) {
            img.src = "{{ asset('images/futsal.png') }}";
        }
        else {
            img.src = "{{ asset('images/default.png') }}";
        }
    }

    select.addEventListener('change', ubahGambar);

    ubahGambar();

});
</script>
@endsection