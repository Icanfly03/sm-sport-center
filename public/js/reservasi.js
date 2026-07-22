/**
 * Mengisi grid "Jam Tersedia (merah = sudah terisi)" secara live setiap kali
 * Lapangan atau Tanggal Main berubah, dengan memanggil endpoint
 * GET /reservasi/ketersediaan (ReservasiController::ketersediaan).
 *
 * Klik pill hijau (tersedia) akan otomatis mengisi dropdown Jam Mulai /
 * Jam Selesai: klik pertama -> Jam Mulai, klik kedua (jam setelahnya)
 * -> Jam Selesai, sekaligus menyorot pill di antara keduanya.
 */
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('[data-reservasi-form]');
    if (!form) return;

    const lapanganEl = form.querySelector('[name="lapangan_id"]');
    const tanggalEl = form.querySelector('[name="tanggal_main"]');
    const jamMulaiEl = form.querySelector('[name="jam_mulai"]');
    const jamSelesaiEl = form.querySelector('[name="jam_selesai"]');
    const grid = form.querySelector('[data-grid-jam]');
    const excludeId = form.dataset.excludeId || '';
    const ketersediaanUrl = form.dataset.ketersediaanUrl;

    let jamTerisiSet = new Set();

    function muatKetersediaan() {
        if (!lapanganEl.value || !tanggalEl.value) {
            grid.innerHTML = '<p class="empty" style="padding:10px 0;">Pilih lapangan &amp; tanggal dahulu untuk melihat jam tersedia.</p>';
            return;
        }

        grid.classList.add('loading');
        const params = new URLSearchParams({
            lapangan_id: lapanganEl.value,
            tanggal: tanggalEl.value,
        });
        if (excludeId) params.set('exclude_id', excludeId);

        fetch(`${ketersediaanUrl}?${params.toString()}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        })
            .then((res) => res.json())
            .then((data) => renderGrid(data.jam || []))
            .catch(() => {
                grid.innerHTML = '<p class="empty" style="padding:10px 0;">Gagal memuat ketersediaan jam.</p>';
            });
    }

    function renderGrid(daftarJam) {
        jamTerisiSet = new Set(daftarJam.filter((j) => j.terisi).map((j) => j.jam));
        grid.classList.remove('loading');
        grid.innerHTML = '';

        daftarJam.forEach((item) => {
            const pill = document.createElement('div');
            pill.textContent = item.jam;
            pill.dataset.jam = item.jam;
            pill.className = 'pill-jam ' + (item.terisi ? 'terisi' : 'tersedia');
            if (!item.terisi) {
                pill.addEventListener('click', () => pilihJam(item.jam));
            }
            grid.appendChild(pill);
        });

        sorotDipilih();
    }

    function pilihJam(jam) {
        if (!jamMulaiEl.value || (jamMulaiEl.value && jamSelesaiEl.value)) {
            // mulai seleksi baru
            jamMulaiEl.value = jam;
            jamSelesaiEl.value = '';
        } else if (jam > jamMulaiEl.value) {
            jamSelesaiEl.value = jam;
        } else {
            // klik jam lebih awal dari Jam Mulai -> jadikan Jam Mulai baru
            jamMulaiEl.value = jam;
            jamSelesaiEl.value = '';
        }
        sorotDipilih();
    }

    function sorotDipilih() {
        grid.querySelectorAll('.pill-jam').forEach((pill) => {
            const jam = pill.dataset.jam;
            const dalamRentang = jamMulaiEl.value && jam >= jamMulaiEl.value &&
                (jamSelesaiEl.value ? jam < jamSelesaiEl.value : jam === jamMulaiEl.value);
            pill.classList.toggle('dipilih', !!dalamRentang && !jamTerisiSet.has(jam));
        });
    }

    lapanganEl.addEventListener('change', muatKetersediaan);
    tanggalEl.addEventListener('change', muatKetersediaan);
    jamMulaiEl.addEventListener('change', sorotDipilih);
    jamSelesaiEl.addEventListener('change', sorotDipilih);

    muatKetersediaan();
});
