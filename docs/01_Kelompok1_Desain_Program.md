# Kelompok Pekerjaan 1: Menulis Kode Program Dasar

**Unit:** J.620100.009.01 (spesifikasi program), J.620100.016.01 (guidelines & best practices), J.620100.019.02 (library/komponen pre-existing)
**Hasil yang diminta:** Flowchart dan UML (Activity Diagram & Class Diagram)

---

## 1. Flowchart Sistem

![Flowchart](diagram/01_flowchart.png)

**Penjelasan:**
1. Program dimulai dengan membuka `index.php`. Sistem mengambil data pengguna & produk dari database lalu menampilkannya dalam tabel.
2. Admin memilih aksi: **Tambah**, **Edit**, **Hapus**, atau keluar.
3. **Tambah:** input form → bersihkan input → validasi. Jika tidak valid, muncul pesan error SweetAlert2 dan admin mengisi ulang. Jika valid, data di-`INSERT` dengan prepared statement.
4. **Edit:** sistem mengecek apakah ID ada. Jika tidak ada, muncul pesan "Data tidak ditemukan". Jika ada, form berisi data lama ditampilkan. Tombol **Batal** kembali ke halaman utama tanpa mengubah data. Data yang valid di-`UPDATE`.
5. **Hapus:** muncul konfirmasi SweetAlert2. Pilihan **Batal** tidak mengubah apa pun, sedangkan **Ya, Hapus!** menjalankan `DELETE`.
6. Setiap operasi yang berhasil memunculkan notifikasi sukses, lalu kembali ke konektor **(A)** (halaman utama).

**Simbol yang dipakai:** oval (terminal), persegi panjang (proses), jajaran genjang (input), belah ketupat (keputusan), silinder (akses database), dokumen (tampilan/pesan), lingkaran (konektor).

---

## 2. Activity Diagram

Activity diagram dibagi tiga *swimlane*: **Admin**, **Sistem**, dan **Database**.

### 2.1 Tambah Data
![Activity Tambah](diagram/02_activity_tambah.png)

### 2.2 Ubah Data
![Activity Ubah](diagram/03_activity_ubah.png)

### 2.3 Hapus Data
![Activity Hapus](diagram/04_activity_hapus.png)

**Notasi:** lingkaran hitam = awal, lingkaran bercincin = akhir, kotak sudut bulat = aktivitas, belah ketupat = keputusan/penggabungan, `[...]` = kondisi (*guard*).

---

## 3. Class Diagram

![Class Diagram](diagram/05_class_diagram.png)

**Penjelasan class:**

| Class | Peran | Konsep OOP |
|---|---|---|
| `Database` | Membuat satu koneksi PDO ke MySQL | **Singleton**, konstruktor `private`, method `static` |
| `Model` | Class induk abstrak: `getAll()`, `getById()`, `delete()` | **Abstraksi**, **enkapsulasi** (properti `protected`) |
| `Pengguna` | Model tabel `pengguna` + cek email unik | **Pewarisan** (`extends Model`), **polimorfisme** (`create`, `update`, `validate` versi sendiri) |
| `Produk` | Model tabel `produk` | **Pewarisan**, **polimorfisme** |
| `Validator` | Membersihkan & memvalidasi input | *Method chaining*, method `static sanitize()` |
| `Flash` | Menyimpan pesan notifikasi di session untuk SweetAlert2 | Method `static` |

**Relasi:**
- `Pengguna` dan `Produk` **mewarisi** `Model` (panah segitiga kosong).
- `Model` **memakai** `Database` untuk mendapatkan koneksi (panah putus-putus).
- `Pengguna` dan `Produk` **memakai** `Validator` di method `validate()`.

---

## 4. Use Case Diagram (tambahan, sesuai SRS NFR-I.5)

![Use Case](diagram/08_use_case.png)

Aktor tunggal **Admin** dapat melihat, menambah, mengubah, dan menghapus data pengguna dan produk.
Menambah/mengubah selalu menyertakan (*include*) **Validasi input**. Menghapus selalu menyertakan **Konfirmasi hapus (SweetAlert2)**.

---

## 5. Pemetaan Kebutuhan → Kode

| ID SRS | Kebutuhan | Diterapkan di |
|---|---|---|
| FR-U.1 / FR-P.1 | Tampilkan daftar data | `index.php`, `Model::getAll()` |
| FR-U.2 / FR-P.2 | Form tambah | `tambah_pengguna.php`, `tambah_produk.php` |
| FR-U.3 / FR-P.3 | Lihat & ubah data | `update_pengguna.php`, `update_produk.php` |
| FR-U.4 / FR-P.4 | Hapus setelah konfirmasi | `assets/js/app.js`, `delete.php` |
| FR-U.5 / FR-P.5 | Atribut tabel | `database/simaset.sql` |
| FR-C.1 | Notifikasi sukses | `Flash` + `showFlash()` di `app.js` |
| FR-C.2 | Konfirmasi hapus | SweetAlert2 di `app.js` |
| FR-C.3 | Validasi input | `Validator`, `validate()` di model |
| NFR-I.1 – I.4 | PHP Native, MySQL, HTML/CSS/JS, Bootstrap 5 + SweetAlert2 | seluruh proyek |
| NFR-I.6 | Prepared statement | semua method di `Model`, `Pengguna`, `Produk` |
| NFR-I.9 | Query < 1 detik | diukur di footer & laporan pengujian |
| NFR-I.10 | Validasi & sanitasi | `Validator::sanitize()` + aturan validasi |
