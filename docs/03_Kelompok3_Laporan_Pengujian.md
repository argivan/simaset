# Kelompok Pekerjaan 3: Laporan Proyek dan Pengujian Program

**Unit:** J.620100.023.02 (dokumen kode program), J.620100.025.02 (debugging), J.620100.033.02 (pengujian unit program)
**Hasil yang diminta:** Dokumen Hasil Pengujian Program

---

## 1. Ringkasan Proyek

| Item | Keterangan |
|---|---|
| Nama sistem | SIMASET (Sistem Manajemen Multi-Tabel Sederhana) |
| Fungsi | CRUD data Pengguna dan Produk berbasis web |
| Teknologi | PHP Native (OOP, PDO), MySQL/MariaDB, Bootstrap 5.3, SweetAlert2 v11 |
| Metode | Waterfall: Requirements → Design → Implementation → Testing |
| Lingkungan uji | PHP 8.3, MariaDB 10.11, Google Chrome (desktop 1280px & mobile 375px) |
| Jenis pengujian | Black box (skenario SRS Bab 8), unit test (class Validator), uji kinerja |

## 2. Dokumentasi Kode (Komentar)

Setiap file PHP diberi blok komentar berisi nama file, fungsi, dan alur. Setiap method diberi PHPDoc (`@param`, `@return`).
Contoh dari `classes/Model.php`:

```php
/**
 * Delete: menghapus satu baris berdasarkan ID.
 *
 * @param int $id ID data yang dihapus
 * @return bool true jika ada baris yang terhapus, false jika ID tidak ada
 */
public function delete(int $id): bool
{
    $sql  = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->rowCount() > 0;
}
```

## 3. Hasil Pengujian Black Box

**Ringkasan: 23 dari 23 skenario berhasil.**

### A. Pengujian Fungsionalitas Create (Tambah Data)
| No | Kode | Modul | Skenario Pengujian | Hasil yang Diharapkan | Hasil Pengujian | Status |
|---|---|---|---|---|---|---|
| 1 | A1 | Pengguna | Tambah pengguna valid (Wawan, Wawan@Ipwija.ac.id) | Data tersimpan, redirect ke index.php, SweetAlert sukses | Data tersimpan (1 baris), redirect ke index.php, SweetAlert "Berhasil: Data pengguna berhasil ditambahkan." | ✅ Berhasil |
| 2 | A2 | Pengguna | Kirim formulir pengguna dengan Nama kosong | Pesan error (HTML5 required / server), data tidak tersimpan | Browser menahan form (pesan HTML5 required muncul); validasi server: "Nama wajib diisi."; data tidak tersimpan | ✅ Berhasil |
| 3 | A3 | Pengguna | Email format salah ("Wawan@ipwija") | Pesan error validasi email, data tidak tersimpan | HTML5 meloloskan "Wawan@ipwija", server menolak: "Format Email tidak valid (contoh: nama@domain.com)."; data tidak tersimpan | ✅ Berhasil |
| 4 | A4 | Produk | Tambah produk valid (Macbook Pro 1 Tb, 10000000, 5) | Data tersimpan, redirect ke index.php, SweetAlert sukses | Data tersimpan (1 baris), redirect ke index.php, SweetAlert "Berhasil: Data produk berhasil ditambahkan." | ✅ Berhasil |
| 5 | A5 | Produk | Harga diisi teks ("Sepuluh Ribu") | Pesan error "Harga harus angka", data tidak tersimpan | Input type="number" menolak teks di browser; server juga menolak: "Harga harus berupa angka."; data tidak tersimpan | ✅ Berhasil |

### B. Pengujian Fungsionalitas Read (Lihat Data)
| No | Kode | Modul | Skenario Pengujian | Hasil yang Diharapkan | Hasil Pengujian | Status |
|---|---|---|---|---|---|---|
| 1 | B1 | Umum | Akses halaman utama (index.php) | Semua data Pengguna & Produk tampil dalam tabel Bootstrap | Tabel Pengguna 3 baris (DB 3), tabel Produk 4 baris (DB 4) | ✅ Berhasil |
| 2 | B2 | Umum | Periksa tabel saat kosong | Tabel menampilkan pesan "Tidak ada data..." | Muncul "Tidak ada data pengguna." dan "Tidak ada data produk." | ✅ Berhasil |
| 3 | B3 | Umum | Periksa responsivitas (lebar 375px) | Tabel & tombol tetap rapi dan dapat digunakan di mobile | Halaman & kedua tabel muat di layar 375px tanpa digeser; tombol Edit/Hapus terlihat | ✅ Berhasil |

### C. Pengujian Fungsionalitas Update (Ubah Data)
| No | Kode | Modul | Skenario Pengujian | Hasil yang Diharapkan | Hasil Pengujian | Status |
|---|---|---|---|---|---|---|
| 1 | C1 | Pengguna | Edit Pengguna A, ubah Nama menjadi "Budi Santoso" | Data diperbarui, redirect ke index.php, SweetAlert sukses | Nama di DB menjadi "Budi Santoso", redirect ke index.php, SweetAlert "Berhasil: Data pengguna berhasil diperbarui." | ✅ Berhasil |
| 2 | C2 | Produk | Edit Produk B, ubah Stok menjadi -1 | Pesan error validasi (stok >= 0), data tidak diubah | Browser menolak lewat min="0"; server: "Stok tidak boleh kurang dari 0."; stok tetap 12 | ✅ Berhasil |
| 3 | C3 | Umum | Ubah data lalu klik tombol Batal | Data tidak diubah, kembali ke index.php | Kembali ke index.php, nama tetap "Budi Santoso" | ✅ Berhasil |

### D. Pengujian Fungsionalitas Delete (Hapus Data)
| No | Kode | Modul | Skenario Pengujian | Hasil yang Diharapkan | Hasil Pengujian | Status |
|---|---|---|---|---|---|---|
| 1 | D1 | Umum | Klik tombol "Hapus" pada salah satu data | Muncul dialog konfirmasi SweetAlert2 | Dialog "Hapus data?" muncul: "Data "Wawan" akan dihapus permanen." dengan tombol Batal & Ya, Hapus! | ✅ Berhasil |
| 2 | D2 | Umum | Pada SweetAlert, klik "Batal" | Data tidak terhapus, dialog hilang | Dialog tertutup, data masih ada di DB | ✅ Berhasil |
| 3 | D3 | Umum | Pada SweetAlert, klik "Ya, Hapus!" | Data terhapus, redirect ke index.php, SweetAlert sukses hapus | Data hilang dari DB, SweetAlert "Terhapus: Data Pengguna berhasil dihapus." | ✅ Berhasil |

### E. Pengujian Keamanan & Penanganan Kesalahan
| No | Kode | Modul | Skenario Pengujian | Hasil yang Diharapkan | Hasil Pengujian | Status |
|---|---|---|---|---|---|---|
| 1 | E1 | Pengguna | Isi Nama dengan string SQL Injection (' OR '1'='1 --) | Diperlakukan sebagai teks biasa, tidak memengaruhi query lain | Tersimpan apa adanya sebagai teks "' OR '1'='1 --", jumlah baris hanya bertambah 1 (2 -> 3), tabel lain utuh | ✅ Berhasil |
| 2 | E2 | Umum | Akses delete.php langsung di URL tanpa parameter | Redirect ke index.php dengan SweetAlert Error informatif | Redirect ke index.php, SweetAlert "Akses tidak valid: Data hanya bisa dihapus melalui tombol Hapus." | ✅ Berhasil |
| 3 | E3 | Umum | Akses update_pengguna.php?id=99999 (ID tidak ada) | Pesan data tidak ditemukan / redirect dengan SweetAlert Error | Redirect ke index.php, SweetAlert "Data tidak ditemukan: Pengguna dengan ID 99999 tidak ditemukan." | ✅ Berhasil |

### F. Pengujian Tambahan (di luar SRS)
| No | Kode | Modul | Skenario Pengujian | Hasil yang Diharapkan | Hasil Pengujian | Status |
|---|---|---|---|---|---|---|
| 1 | F1 | Pengguna | Tambah pengguna dengan email yang sudah terdaftar | Ditolak karena email harus unik | Server menolak: "Email sudah terdaftar, gunakan email lain."; tidak ada data ganda | ✅ Berhasil |
| 2 | F2 | Umum | POST ke delete.php dengan nama tabel di luar daftar (table=users) | Ditolak, tidak ada data terhapus | Server membalas 302 ke index.php dengan pesan "Parameter tabel atau ID tidak valid", jumlah pengguna tetap 3 | ✅ Berhasil |
| 3 | F3 | Umum | SQL Injection lewat URL: update_pengguna.php?id=1 OR 1=1 | Ditolak sebagai ID tidak valid | Redirect ke index.php, SweetAlert "Gagal: ID pengguna tidak valid." | ✅ Berhasil |
| 4 | F4 | Pengguna | Isi Nama dengan tag HTML <script> | Tag dibersihkan (sanitize), tidak dieksekusi | Tag dibuang, tersimpan sebagai "alert(1)Rina" | ✅ Berhasil |

### G. Pengujian Kinerja (NFR-I.9)
| No | Kode | Modul | Skenario Pengujian | Hasil yang Diharapkan | Hasil Pengujian | Status |
|---|---|---|---|---|---|---|
| 1 | G1 | Umum | Ukur waktu muat halaman & waktu eksekusi query CRUD | Waktu eksekusi query < 1 detik | Query: Create: 0.86 ms; Read: 0.30 ms; Update: 0.45 ms; Delete: 0.29 ms. Halaman: index.php: 1.5 ms, tambah_pengguna.php: 0.8 ms, update_produk.php?id=2: 1.1 ms | ✅ Berhasil |
| 2 | G2 | Umum | Periksa semua halaman dari pesan galat PHP (Parse, Fatal, Warning, Notice) | Tidak ada pesan galat yang tampil | 5 halaman diperiksa, tidak ada galat | ✅ Berhasil |

## 4. Hasil Pengujian Unit (Class Validator)

Dijalankan dengan perintah `php tests/ValidatorTest.php`:

```
=== Unit Test Validator ===

[LULUS] sanitize: buang tag HTML & spasi
[LULUS] sanitize: kolom yang tidak dikirim menjadi string kosong
[LULUS] sanitize: kolom di luar daftar diabaikan
[LULUS] sanitize: nilai array diubah jadi string kosong
[LULUS] required: kosong -> error
[LULUS] required: terisi -> lolos
[LULUS] maxLength: 100 karakter -> lolos
[LULUS] maxLength: 101 karakter -> error
[LULUS] email: Wawan@Ipwija.ac.id -> lolos
[LULUS] email: Wawan@ipwija -> error
[LULUS] email: tanpa @ -> error
[LULUS] integer: 10000000 -> lolos
[LULUS] integer: 0 -> lolos
[LULUS] integer: "Sepuluh Ribu" -> error
[LULUS] integer: -1 -> error
[LULUS] integer: 12.5 -> error
[LULUS] integer: melebihi batas INT -> error
[LULUS] addError: hanya pesan pertama yang disimpan
[LULUS] statusStok: 0 -> Habis
[LULUS] statusStok: 5 -> Menipis
[LULUS] statusStok: 6 -> Tersedia

Hasil: 21 lulus, 0 gagal
```

## 5. Rekap Kriteria Pengujian (SRS Bab 7)

| Jenis Pengujian | Status Penerimaan (SRS) | Hasil |
|---|---|---|
| Pengujian Fungsional | CRUD berhasil 100% tanpa error fatal | ✅ Semua skenario CRUD (A, B, C, D) berhasil |
| Pengujian Validasi Input | Input salah ditolak + pesan error jelas | ✅ Nama kosong, email salah, harga teks, stok negatif, email ganda ditolak dengan pesan SweetAlert2 dan tanda merah di kolom |
| Pengujian Keamanan (SQL Injection) | String berbahaya tidak dieksekusi | ✅ `' OR '1'='1 --` tersimpan sebagai teks biasa; injeksi lewat URL & nama tabel ditolak |
| Pengujian Antarmuka (UI/UX) | Responsif & SweetAlert2 berfungsi | ✅ Rapi di 1280px & 375px; SweetAlert2 muncul saat simpan, gagal, dan hapus |
| Pengujian Kinerja | Query < 1 detik | ✅ Semua query di bawah 2 ms |

## 6. Catatan Debugging

| No | Masalah yang Ditemukan | Penyebab | Perbaikan | Hasil |
|---|---|---|---|---|
| 1 | Di layar HP (375px), kolom **Aksi** (Edit/Hapus) terdorong keluar layar | Teks tombol "Edit" & "Hapus" dan email panjang membuat tabel lebih lebar dari layar | Teks tombol disembunyikan di layar kecil (`d-none d-md-inline`), tombol ditumpuk vertikal (`flex-column flex-sm-row`), email boleh terpotong (`word-break`) | Semua kolom terlihat di 375px (screenshot 06) |
| 2 | Email `Wawan@ipwija` lolos dari validasi browser | `input type="email"` di HTML5 menerima domain tanpa titik | Validasi tambahan di server: `filter_var($email, FILTER_VALIDATE_EMAIL)` | Ditolak dengan pesan "Format Email tidak valid" (skenario A3) |
| 3 | Harga/stok di luar batas kolom INT bisa membuat query gagal | Batas INT MySQL 2.147.483.647 | Aturan `integer()` di `Validator` memakai `max_range` | Ditolak dengan pesan "terlalu besar" (unit test) |
| 4 | Setelah nama variabel `$p`/`$pr` diganti `$pengguna`/`$produk`, tombol Hapus tidak berfungsi (skenario D1 gagal) | Isi perulangan sudah memakai `$pengguna`, tetapi baris `foreach ($daftarPengguna as $no => $p)` belum diganti, sehingga muncul galat **Warning: Undefined variable** dan ID di form hapus bernilai 0 | Baris `foreach` disamakan: `foreach ($daftarPengguna as $index => $pengguna)`. Ditambah skenario G2 yang memeriksa pesan galat di semua halaman | D1–D3 dan G2 berhasil |
| 5 | Kolom Aksi tabel Produk terdorong keluar layar HP setelah badge status stok ditambahkan | Badge menambah lebar kolom Stok | Badge turun ke baris baru di layar kecil (`<br class="d-sm-none">`), kolom No disembunyikan di HP (`d-none d-sm-table-cell`). Pemeriksaan B3 diperketat agar mengukur lebar tabel | B3 berhasil (screenshot 06) |

### Jenis Galat PHP dan Penanganannya di Proyek

| Jenis Galat | Contoh Penyebab | Menghentikan Script? | Pencegahan di SIMASET |
|---|---|---|---|
| Parse Error (Syntax) | Lupa titik koma `;` atau kurung | Ya | Semua file dicek dengan `php -l` sebelum diuji |
| Fatal Error | Memanggil class/fungsi yang tidak ada | Ya | Autoload class (`spl_autoload_register`), `require_once` untuk file wajib |
| Warning | File include tidak ada, variabel tidak terdefinisi (PHP 8) | Tidak | Bug no. 4 di atas; skenario G2 memastikan tidak ada Warning |
| Notice | Mengakses indeks array yang belum ada | Tidak | Operator `??` (null coalescing), misalnya `$errors['nama'] ?? ''` |
| Exception database | Koneksi gagal, query gagal | Ya, jika tidak ditangkap | `try Ellipsis catch (PDOException $e)` dengan pesan yang ramah |

## 7. Bukti Tampilan (Screenshot)

| No | Keterangan | File |
|---|---|---|
| 1 | Notifikasi sukses tambah pengguna | ![](screenshot/01_create_pengguna_sukses.png) |
| 2 | Validasi Nama kosong | ![](screenshot/02_create_nama_kosong.png) |
| 3 | Validasi format email salah | ![](screenshot/03_create_email_salah.png) |
| 4 | Validasi harga berupa teks | ![](screenshot/04_create_harga_teks.png) |
| 5 | Halaman utama (desktop) | ![](screenshot/05_read_index_desktop.png) |
| 6 | Halaman utama (mobile 375px) | ![](screenshot/06_read_index_mobile.png) |
| 7 | Form produk (mobile) | ![](screenshot/07_form_produk_mobile.png) |
| 8 | Validasi stok negatif | ![](screenshot/08_update_stok_negatif.png) |
| 9 | Konfirmasi hapus SweetAlert2 | ![](screenshot/09_delete_konfirmasi.png) |
| 10 | Notifikasi sukses hapus | ![](screenshot/10_delete_sukses.png) |
| 11 | SQL Injection tersimpan sebagai teks | ![](screenshot/11_sql_injection_literal.png) |
| 12 | Akses delete.php langsung | ![](screenshot/12_akses_delete_langsung.png) |
| 13 | ID tidak ditemukan | ![](screenshot/13_id_tidak_ada.png) |
| 14 | Tabel kosong | ![](screenshot/14_read_tabel_kosong.png) |

## 8. Kesimpulan

Seluruh kebutuhan fungsional (FR-U, FR-P, FR-C) dan non-fungsional (NFR-I.1 – NFR-I.10) SIMASET sudah diterapkan dan diuji.
Hasilnya, 23 dari 23 skenario black box dan seluruh unit test berhasil. Kriteria penerimaan SRS Bab 6 terpenuhi:
CRUD berfungsi penuh untuk kedua entitas, prepared statement diterapkan dan terbukti menahan SQL injection,
antarmuka responsif dengan notifikasi SweetAlert2, serta input divalidasi dengan benar.
