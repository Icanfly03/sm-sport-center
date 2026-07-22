@extends('layouts.app')

@section('title', 'Edit Reservasi')
@section('heading', 'Edit Reservasi #' . $reservasi->id)

@section('content')

<div class="form-card">
    <form method="POST" action="{{ route('reservasi.update', $reservasi) }}" data-reservasi-form
          data-ketersediaan-url="{{ route('reservasi.ketersediaan') }}" data-exclude-id="{{ $reservasi->id }}">
        @csrf
        @method('PUT')

        <label for="lapangan_id">Lapangan</label>
        <select id="lapangan_id" name="lapangan_id" required>
            @foreach ($lapangans as $l)
                <option value="{{ $l->id }}" @selected(old('lapangan_id', $reservasi->lapangan_id) == $l->id)>
                    {{ $l->nama_lapangan }} - Rp{{ number_format($l->harga_per_jam, 0, ',', '.') }}/jam
                </option>
            @endforeach
        </select>

        <div class="preview-lapangan">
            <img id="previewLapangan"
                src="{{ asset('images/default.png') }}"
                alt="Preview Lapangan">
        </div>

        <label for="tanggal_main">Tanggal Main</label>
        <input type="date" id="tanggal_main" name="tanggal_main" value="{{ old('tanggal_main', \Illuminate\Support\Carbon::parse($reservasi->tanggal_main)->toDateString()) }}" required>

        <div class="jam-tersedia-label">
            Jam Tersedia <span class="jam-tersedia-hint">(merah = sudah terisi, tidak termasuk reservasi ini sendiri)</span>
        </div>
        <div class="grid-jam" data-grid-jam>
            <p class="empty" style="padding:10px 0;">Memuat...</p>
        </div>

        <div class="row-2col" style="margin-top:16px;">
            <div>
                <label for="jam_mulai">Jam Mulai</label>
                <select id="jam_mulai" name="jam_mulai" required>
                    @foreach ($jamList as $jam)
                        <option value="{{ $jam }}" @selected(old('jam_mulai', substr($reservasi->jam_mulai, 0, 5)) == $jam)>{{ $jam }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="jam_selesai">Jam Selesai</label>
                <select id="jam_selesai" name="jam_selesai" required>
                    @foreach ($jamList as $jam)
                        <option value="{{ $jam }}" @selected(old('jam_selesai', substr($reservasi->jam_selesai, 0, 5)) == $jam)>{{ $jam }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div style="margin-top:18px;">
            <button type="submit">Simpan Perubahan</button>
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