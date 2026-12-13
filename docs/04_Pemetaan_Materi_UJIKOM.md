# Pemetaan Materi UJIKOM ke Proyek SIMASET

Dokumen ini menunjukkan di mana setiap materi UJIKOM dipakai dalam kode SIMASET,
ditambah persiapan pertanyaan yang mungkin diajukan asesor.

---

## 1. Menggunakan Spesifikasi Program (J.620100.009.01)

### SDLC → Metode Waterfall SIMASET

| Fase SDLC (materi) | Penerapan di SIMASET | Hasil |
|---|---|---|
| Perencanaan Sistem | Lingkup: CRUD Pengguna & Produk, alat Laragon + VS Code | SRS Bab 1–2 |
| Analisis Sistem | Kebutuhan fungsional & non-fungsional | SRS Bab 3–4 |
| Perancangan Sistem | Flowchart, Activity, Class, Use Case, ERD, LRS | `docs/01_...`, `docs/02_...` |
| Implementasi Sistem | Penulisan kode PHP OOP + pengujian | Folder proyek, `docs/03_...` |
| Pemeliharaan Sistem | Perbaikan bug dari hasil uji (catatan debugging) | `docs/03_...` bagian 6 |

**Flowchart** = gambaran visual algoritma memakai simbol standar → `docs/diagram/01_flowchart.png`.

---

## 2. Coding Guidelines & Best Practices (J.620100.016.01)

| Materi | Contoh di SIMASET |
|---|---|
| Variabel camelCase, huruf awal kecil | `$daftarPengguna`, `$formAction`, `$pageTitle` |
| Konstanta huruf kapital + garis bawah | `DB_HOST`, `BATAS_STOK_MENIPIS`, `Validator::INT_MAX` |
| Function camelCase | `getAll()`, `getById()`, `statusStok()`, `getIdFromUrl()` |
| Nama mudah dipahami, tanpa angka | `emailExists()`, `sanitize()`, bukan `cek1()` |
| Spasi setelah koma antar argumen | `filter_var($value, FILTER_VALIDATE_EMAIL)` |
| Indentasi setiap blok, blok dalam `{ }` | Indentasi 4 spasi di semua file |
| Structured/modular, tanpa GO TO | Kode dipecah per class & per file |
| Satu variabel untuk satu tujuan | `$data` (isi form) terpisah dari `$errors` (pesan error) |
| Kode didokumentasikan dengan komentar | Komentar di setiap file & PHPDoc di setiap method |
| Error return values | Method `create()`, `update()`, `delete()` mengembalikan `true`/`false`; `validate()` mengembalikan daftar error (kosong = valid) |

### Paradigma Pemrograman

| Paradigma (materi) | Dipakai di SIMASET |
|---|---|
| Procedural | Alur halaman: bersihkan → validasi → simpan → notifikasi (`tambah_pengguna.php`) |
| Functional (pure function) | `rupiah()`, `e()`, `statusStok()`: output hanya bergantung pada input |
| Object-Oriented | Class `Database`, `Model`, `Pengguna`, `Produk`, `Validator`, `Flash` |
| Logical | Tidak dipakai (khas bahasa seperti Prolog) |

### Empat Pilar OOP

| Pilar | Contoh di SIMASET |
|---|---|
| **Encapsulation** | Properti `private $connection` di `Database`, `protected $db` di `Model`; hanya bisa diakses lewat method |
| **Inheritance** | `class Pengguna extends Model` mewarisi `getAll()`, `getById()`, `delete()` |
| **Abstraction** | `abstract class Model` dengan method abstrak `create()`, `update()`, `validate()` |
| **Polymorphism** | `validate()` punya isi berbeda di `Pengguna` (cek email) dan `Produk` (cek angka) |

### Galat / Error

Lihat tabel "Jenis Galat PHP dan Penanganannya" di `docs/03_Kelompok3_Laporan_Pengujian.md` (Parse, Fatal, Warning, Notice).

---

## 3. Tipe Data & Kontrol Program (J.620100.017.02)

### Tipe Data

| Tipe | Contoh di SIMASET |
|---|---|
| Integer | `$id`, harga & stok (`(int) $produk['harga']`) |
| Float | `microtime(true)` untuk menghitung waktu muat halaman (`includes/footer.php`) |
| Boolean | Hasil `delete()`, `emailExists()`, `hasError()` |
| String | `$table`, pesan error, nama & email |
| Array | `$daftarPengguna`, `$errors`, `Pengguna::FIELDS` |
| Object | `new Pengguna()`, objek `PDO` |
| NULL | `getById()` mengembalikan `null` jika data tidak ditemukan |

### Operator

| Operator | Contoh di SIMASET |
|---|---|
| Aritmatika | `(microtime(true) - APP_START) * 1000` (footer), `$index + 1` (nomor baris) |
| Penugasan | `$data = Validator::sanitize(...)`, `$sql .= ' AND ...'` (Pengguna::emailExists) |
| Increment | `$lulus++`, `$gagal++` (tests/ValidatorTest.php) |
| Relasi | `$stok === 0`, `$stok <= BATAS_STOK_MENIPIS`, `(int) $value < $min` |
| Logika | `!$v->hasError('email') && $this->emailExists(...)`, `$model === null \|\| $id === false` |
| Ternary | `isset($errors['nama']) ? 'is-invalid' : ''` (form), `$row === false ? null : $row` (Model) |

### Form: action, method, $_GET, $_POST

| Materi | Contoh di SIMASET |
|---|---|
| `action` | `<form action="tambah_pengguna.php" method="post">` |
| `method="post"` + `$_POST` | Isi form tambah/edit dan form hapus |
| `$_GET` | ID data di URL: `update_pengguna.php?id=3`, dibaca dengan `filter_input(INPUT_GET, 'id', ...)` |

### Percabangan

| Jenis | Contoh di SIMASET |
|---|---|
| `if` | `if ($_SERVER['REQUEST_METHOD'] === 'POST')` di semua halaman form |
| `if...else` | `if ($model->delete($id)) { sukses } else { tidak ditemukan }` di `delete.php` |
| `if...elseif...else` | `statusStok()` di `includes/init.php` (Habis / Menipis / Tersedia) |
| `switch` | Memilih model berdasarkan nama tabel di `delete.php` |

### Perulangan

| Jenis | Contoh di SIMASET |
|---|---|
| `foreach` | Menampilkan baris tabel di `index.php`, `Validator::sanitize()`, autoload di `init.php` |
| `for`, `while`, `do...while` | Tidak diperlukan di SIMASET (data selalu berupa array, jadi `foreach` paling tepat). Contoh penulisannya ada di bagian 4 |

---

## 4. Persiapan Pertanyaan Asesor

**T: Kenapa memakai prepared statement?**
J: Supaya input pengguna dikirim terpisah dari perintah SQL, sehingga string seperti `' OR '1'='1` dianggap teks biasa, bukan perintah. Ini mencegah SQL injection (NFR-I.6, skenario uji E1).

**T: Apa bedanya GET dan POST?**
J: GET mengirim data lewat URL (terlihat, bisa di-bookmark), cocok untuk mengambil data seperti `?id=3`. POST mengirim data di badan request (tidak terlihat di URL), cocok untuk mengubah data seperti simpan dan hapus.

**T: Kenapa hapus data memakai POST, bukan link GET?**
J: Agar data tidak terhapus hanya karena URL dibuka atau di-*prefetch* browser. Skenario E2 membuktikan akses langsung ke `delete.php` ditolak.

**T: Di mana inheritance-nya?**
J: `Pengguna` dan `Produk` adalah turunan dari `Model` (`extends Model`), jadi `getAll()`, `getById()`, dan `delete()` cukup ditulis sekali di `Model`.

**T: Kenapa validasi di server kalau HTML5 sudah punya `required`?**
J: Validasi HTML5 bisa dilewati (misalnya lewat Inspect Element atau Postman), dan `type="email"` masih menerima `Wawan@ipwija`. Validasi server adalah pertahanan yang sebenarnya (skenario A3).

**T: Apa itu Singleton di class Database?**
J: Pola yang memastikan hanya ada satu objek koneksi selama satu request. Konstruktornya `private`, dan objek diambil lewat `Database::getInstance()`.

**T: Coba tunjukkan perulangan `for` dan `while`.**

```php
// for: counted loop, mencetak nomor 1 sampai 5
for ($i = 1; $i <= 5; $i++) {
    echo "Baris ke-{$i}<br>";
}

// while: uncounted loop, membaca hasil query satu per satu
$stmt = $db->prepare('SELECT nama FROM pengguna');
$stmt->execute();
while ($baris = $stmt->fetch()) {
    echo $baris['nama'] . '<br>';
}

// do...while: dijalankan minimal 1 kali, baru cek kondisi
$percobaan = 0;
do {
    $percobaan++;
} while ($percobaan < 3);
```

**T: Apa beda Warning dan Fatal Error?**
J: Fatal Error menghentikan script (misalnya memanggil fungsi yang tidak ada), sedangkan Warning tidak menghentikan script (misalnya variabel belum didefinisikan). Contoh nyatanya ada di catatan debugging no. 4.

**T: Bagaimana mengukur waktu eksekusi query < 1 detik?**
J: Waktu dicatat dengan `microtime(true)` sebelum dan sesudah proses, lalu selisihnya dihitung. Hasilnya tampil di footer ("Waktu muat halaman") dan di skenario uji G1 (semua query di bawah 2 ms).
