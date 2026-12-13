# SIMASET: Sistem Manajemen Multi-Tabel Sederhana

Aplikasi web CRUD untuk tabel **Pengguna** dan **Produk**.
Dibuat dengan PHP Native (OOP + PDO), MySQL, Bootstrap 5, dan SweetAlert2, sesuai Dokumen Kebutuhan Perangkat Lunak (SRS) SIMASET.

---

## Cara Memasang di Laragon

1. **Ekstrak** folder `simaset` ke `C:\laragon\www\`, sehingga menjadi `C:\laragon\www\simaset\`.
2. Buka **Laragon**, lalu klik **Start All** (Apache & MySQL menyala).
3. **Buat database:**
   - Buka `http://localhost/phpmyadmin`, lalu login dengan user `root` dan password kosong.
   - Klik tab **Import**, pilih file `database/simaset.sql`, lalu klik **Go/Kirim**.
   - Database `simaset` beserta tabel `pengguna` dan `produk` otomatis terbentuk.
4. **Jalankan aplikasi:** buka `http://localhost/simaset` (atau `http://simaset.test` jika virtual host Laragon aktif).

> Jika user/password MySQL kamu berbeda, ubah di `config/config.php`.

## Cara Membuka di VS Code

- **File → Open Folder…**, lalu pilih `C:\laragon\www\simaset`, **atau**
- Di Laragon klik **Terminal**, lalu ketik `cd www\simaset` dan `code .`

Ekstensi yang disarankan (VS Code akan menawarkannya otomatis): **PHP Intelephense**, **Markdown Preview** (bawaan), dan **Graphviz Interactive Preview** (untuk mengedit file `.dot` diagram).

## Menjalankan Unit Test

Buka terminal VS Code (`Ctrl + ~`) di folder proyek, lalu jalankan:

```
php tests/ValidatorTest.php
```

---

## Struktur Folder

```
simaset/
├── index.php              Halaman utama: tabel Pengguna & Produk
├── tambah_pengguna.php    Tambah pengguna
├── update_pengguna.php    Edit pengguna (?id=)
├── tambah_produk.php      Tambah produk
├── update_produk.php      Edit produk (?id=)
├── delete.php             Hapus data (POST, setelah konfirmasi SweetAlert2)
├── config/                Pengaturan & class koneksi Database
├── classes/               Model, Pengguna, Produk, Validator, Flash
├── includes/              init, header, footer, form
├── assets/                CSS, JS, Bootstrap & SweetAlert2 (lokal)
├── database/simaset.sql   Skrip database
├── tests/                 Unit test
└── docs/                  Dokumen ujian (lihat di bawah)
```

## Dokumen untuk Ujian (folder `docs/`)

| File | Isi | Kelompok Pekerjaan TPD |
|---|---|---|
| `00_Guidelines.md` | Pedoman penulisan kode, keamanan, validasi | Tugas "Melengkapi & menyesuaikan Guidelines" |
| `01_Kelompok1_Desain_Program.md` | Flowchart, Activity Diagram, Class Diagram, Use Case | Kelompok 1: Menulis Kode Program Dasar |
| `02_Kelompok2_Basis_Data.md` | ERD, LRS, kamus data, SQL | Kelompok 2: Menerapkan Basis Data |
| `03_Kelompok3_Laporan_Pengujian.md` | Hasil uji black box, unit test, debugging, jenis galat, screenshot | Kelompok 3: Pengujian Program |
| `04_Pemetaan_Materi_UJIKOM.md` | Pemetaan materi UJIKOM ke kode + persiapan pertanyaan asesor | Semua kelompok |
| `diagram/*.png` | Semua gambar diagram | – |
| `diagram/source/` | Sumber diagram (`.dot` Graphviz & `.py`) untuk diedit | – |
| `screenshot/*.png` | Bukti tampilan hasil pengujian | – |

Buka file `.md` di VS Code lalu tekan **Ctrl + Shift + V** untuk melihat tampilannya beserta gambar.

## Fitur Keamanan

- Semua query memakai **prepared statement** (PDO, emulasi dimatikan)
- Input dibersihkan (`trim`, `strip_tags`) dan divalidasi di server
- Output di-escape dengan `htmlspecialchars` (anti-XSS)
- `delete.php` hanya menerima POST, dengan nama tabel di-*whitelist* dan ID wajib angka
- ID dari URL divalidasi sebagai bilangan bulat positif
