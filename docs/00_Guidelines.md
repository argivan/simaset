# Guidelines Pengembangan SIMASET

Pedoman penulisan kode yang dipakai di proyek ini (TPD Tugas 2: *Melengkapi dan menyesuaikan Guidelines*).
Unit terkait: **J.620100.016.01**, *Menulis kode dengan prinsip sesuai guidelines dan best practices*.

## 1. Lingkungan Kerja

| Komponen | Versi / Alat |
|---|---|
| Web server & PHP | Laragon (Apache + PHP 8.x) |
| Database | MySQL / MariaDB, dikelola lewat phpMyAdmin |
| Editor | Visual Studio Code |
| Library tampilan | Bootstrap 5.3, Bootstrap Icons |
| Library notifikasi | SweetAlert2 v11 |

Library disimpan di `assets/vendor/`, jadi aplikasi tetap berjalan tanpa internet.

## 2. Struktur Folder

```
simaset/
├── index.php                 Halaman utama (Read)
├── tambah_pengguna.php       Create pengguna
├── update_pengguna.php       Update pengguna (?id=)
├── tambah_produk.php         Create produk
├── update_produk.php         Update produk (?id=)
├── delete.php                Delete pengguna/produk (POST)
├── config/
│   ├── config.php            Pengaturan koneksi DB
│   └── Database.php          Class koneksi (Singleton, PDO)
├── classes/
│   ├── Model.php             Class induk abstrak
│   ├── Pengguna.php          Model tabel pengguna
│   ├── Produk.php            Model tabel produk
│   ├── Validator.php         Sanitasi & validasi input
│   └── Flash.php             Pesan notifikasi (session)
├── includes/                 Potongan halaman (header, footer, form, init)
├── assets/                   CSS, JS, dan library (vendor)
├── database/simaset.sql      Skrip pembuatan database
├── tests/ValidatorTest.php   Unit test
└── docs/                     Dokumen desain & pengujian
```

## 3. Aturan Penamaan

| Elemen | Aturan | Contoh |
|---|---|---|
| Class | PascalCase, satu class per file, nama file = nama class | `Pengguna`, `Validator.php` |
| Method & variabel | camelCase | `getById()`, `$daftarProduk` |
| Konstanta | UPPER_SNAKE_CASE | `DB_HOST`, `BATAS_STOK_MENIPIS`, `INT_MAX` |
| Tabel & kolom DB | snake_case, huruf kecil | `id_pengguna`, `nama_produk` |
| File halaman | snake_case, sesuai aksi | `update_produk.php` |

## 4. Aturan Penulisan Kode

1. **Pemrograman berorientasi objek.** Akses database hanya lewat class model (`Pengguna`, `Produk`) yang mewarisi `Model`. Halaman PHP tidak menulis SQL sendiri.
2. **Komentar wajib.** Setiap file diberi blok komentar (nama file, fungsi, alur). Setiap method diberi PHPDoc (`@param`, `@return`).
3. **Indentasi 4 spasi.** Kurung kurawal class dan method ditulis di baris baru (gaya PSR-12).
4. **Satu tanggung jawab per class:** `Database` hanya untuk koneksi, `Validator` hanya untuk validasi, `Flash` hanya untuk notifikasi.
5. **Tanpa duplikasi.** Form tambah dan edit memakai file form yang sama (`includes/form_*.php`). Operasi yang sama untuk semua tabel ditaruh di `Model`.

## 5. Aturan Keamanan

| No | Aturan | Penerapan |
|---|---|---|
| K1 | Semua query DML memakai **prepared statement** (NFR-I.6) | `$stmt = $db->prepare(...); $stmt->execute([...])` di semua model |
| K2 | Prepared statement asli, bukan emulasi | `PDO::ATTR_EMULATE_PREPARES => false` |
| K3 | Input dibersihkan sebelum divalidasi (NFR-I.10) | `Validator::sanitize()`: `trim` + `strip_tags`, hanya kolom yang diizinkan |
| K4 | Validasi di server, bukan hanya HTML5 | `Pengguna::validate()`, `Produk::validate()` |
| K5 | Output selalu di-escape (anti-XSS) | fungsi `e()` = `htmlspecialchars()` |
| K6 | Nama tabel tidak boleh dari input mentah | `delete.php` memakai whitelist `pengguna` / `produk` |
| K7 | ID dari URL wajib bilangan bulat positif | `getIdFromUrl()` dengan `FILTER_VALIDATE_INT` |
| K8 | Hapus data hanya lewat POST | `delete.php` menolak akses GET |
| K9 | Pesan error tidak membocorkan detail server | `PDOException` ditangkap, yang tampil hanya pesan umum |

## 6. Aturan Antarmuka

1. Seluruh tampilan memakai komponen Bootstrap 5 (grid, card, table, form, button) dan harus responsif (NFR-I.7).
2. Tabel dibungkus `.table-responsive`. Di layar HP, tombol aksi hanya menampilkan ikon dan kolom No disembunyikan, sehingga tabel muat tanpa digeser.
3. Semua notifikasi sukses/gagal dan konfirmasi hapus memakai SweetAlert2 (NFR-I.8).
4. Kolom wajib diberi tanda `*` merah. Kolom yang salah diberi kelas `is-invalid` beserta pesannya.

## 7. Aturan Validasi Data

| Kolom | Aturan |
|---|---|
| `nama` | wajib, maksimal 100 karakter |
| `email` | wajib, format email valid (`FILTER_VALIDATE_EMAIL`), maksimal 100 karakter, unik |
| `nama_produk` | wajib, maksimal 100 karakter |
| `harga` | wajib, bilangan bulat, ≥ 0, ≤ 2.147.483.647 |
| `stok` | wajib, bilangan bulat, ≥ 0, ≤ 2.147.483.647 |
