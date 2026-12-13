/**
 * File   : assets/js/app.js
 * Fungsi : Interaksi di sisi browser memakai SweetAlert2.
 */

/**
 * Menampilkan notifikasi flash dari server.
 * Pesan dimasukkan sebagai teks (textContent), bukan HTML, supaya aman.
 *
 * @param {{icon: string, title: string, messages: string[]}} flash
 */
function showFlash(flash) {
    const list = document.createElement('div');
    flash.messages.forEach(function (msg) {
        const line = document.createElement('div');
        line.textContent = msg;
        list.appendChild(line);
    });

    Swal.fire({
        icon: flash.icon,
        title: flash.title,
        html: list,
        confirmButtonColor: '#0d6efd',
        timer: flash.icon === 'success' ? 2500 : undefined,
        timerProgressBar: flash.icon === 'success'
    });
}

/**
 * Konfirmasi sebelum menghapus data (FR-C.2, NFR-I.8).
 * Setiap form dengan class "form-hapus" ditahan dulu; data baru dikirim
 * ke delete.php jika admin menekan "Ya, Hapus!".
 */
document.querySelectorAll('.form-hapus').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        event.preventDefault();

        Swal.fire({
            icon: 'warning',
            title: 'Hapus data?',
            text: 'Data "' + form.dataset.nama + '" akan dihapus permanen.',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            reverseButtons: true
        }).then(function (result) {
            if (result.isConfirmed) {
                form.submit(); // kirim form tanpa memicu event submit lagi
            }
        });
    });
});

/**
 * Tab Pengguna / Produk: ingat tab terakhir yang dibuka, supaya setelah
 * tambah/edit/hapus (halaman dimuat ulang) pengguna kembali ke tab yang sama.
 */
(function () {
    const KUNCI = 'simaset-tab';
    const tombolTab = document.querySelectorAll('#tab-data [data-bs-toggle="tab"]');
    if (tombolTab.length === 0) {
        return;
    }

    try {
        const tersimpan = sessionStorage.getItem(KUNCI);
        const target = tersimpan && document.querySelector('#tab-data [data-bs-target="' + tersimpan + '"]');
        if (target) {
            bootstrap.Tab.getOrCreateInstance(target).show();
        }
    } catch (e) { /* penyimpanan browser tidak tersedia: abaikan */ }

    tombolTab.forEach(function (tombol) {
        tombol.addEventListener('shown.bs.tab', function () {
            try {
                sessionStorage.setItem(KUNCI, tombol.dataset.bsTarget);
            } catch (e) { /* abaikan */ }
        });
    });
})();

/**
 * Kolom pencarian: menyaring baris tabel di sisi browser (tanpa kirim ke server).
 */
document.querySelectorAll('.cari').forEach(function (input) {
    const tbody = document.querySelector(input.dataset.tabel);
    input.addEventListener('input', function () {
        const kata = input.value.trim().toLowerCase();
        let cocok = 0;
        tbody.querySelectorAll('tr[data-baris]').forEach(function (baris) {
            // kolom Aksi (tombol Edit/Hapus) tidak ikut dicari
            const teks = Array.from(baris.cells).slice(0, -1).map(function (c) { return c.textContent; }).join(' ');
            const tampil = teks.toLowerCase().includes(kata);
            baris.classList.toggle('d-none', !tampil);
            if (tampil) {
                cocok++;
            }
        });
        const kosong = tbody.querySelector('.tidak-cocok');
        if (kosong) {
            kosong.classList.toggle('d-none', cocok > 0);
        }
    });
});
