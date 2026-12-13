# Kelompok Pekerjaan 2: Menerapkan Basis Data

**Unit:** J.620100.017.02 (pemrograman terstruktur), J.620100.018.02 (pemrograman berorientasi objek), J.620100.021.02 (akses basis data)
**Hasil yang diminta:** Dokumen spesifikasi database: ER Diagram dan LRS

---

## 1. Entity Relationship Diagram (ERD)

![ERD](diagram/06_erd.png)

**Penjelasan:**
- Ada dua entitas, **PENGGUNA** dan **PRODUK**.
- Atribut bergaris bawah adalah *primary key*.
- Sesuai SRS Bab 5, kedua entitas **tidak memiliki relasi**, sehingga tidak ada belah ketupat relasi maupun kardinalitas.

> Catatan untuk asesor: jika diminta relasi (misalnya pengguna membeli produk), bisa ditambah entitas
> `transaksi` (id_transaksi, id_pengguna FK, id_produk FK, jumlah, tanggal) dengan kardinalitas
> PENGGUNA 1 : N TRANSAKSI N : 1 PRODUK. Ini di luar SRS, jadi tidak diterapkan.

---

## 2. Logical Record Structure (LRS)

![LRS](diagram/07_lrs.png)

---

## 3. Kamus Data

### Tabel `pengguna`

| No | Field | Tipe | Panjang | Kunci | Keterangan |
|---|---|---|---|---|---|
| 1 | id_pengguna | INT | 11 | PK | AUTO_INCREMENT |
| 2 | nama | VARCHAR | 100 | | NOT NULL |
| 3 | email | VARCHAR | 100 | UNIQUE | NOT NULL, format email |

### Tabel `produk`

| No | Field | Tipe | Panjang | Kunci | Keterangan |
|---|---|---|---|---|---|
| 1 | id_produk | INT | 11 | PK | AUTO_INCREMENT |
| 2 | nama_produk | VARCHAR | 100 | | NOT NULL |
| 3 | harga | INT | 11 | | NOT NULL, CHECK ≥ 0 |
| 4 | stok | INT | 11 | | NOT NULL, CHECK ≥ 0 |

---

## 4. Skrip SQL

File lengkap ada di `database/simaset.sql`. Inti pembuatan tabelnya:

```sql
CREATE TABLE pengguna (
    id_pengguna INT          NOT NULL AUTO_INCREMENT,
    nama        VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_pengguna),
    UNIQUE KEY uk_pengguna_email (email)
) ENGINE=InnoDB;

CREATE TABLE produk (
    id_produk   INT          NOT NULL AUTO_INCREMENT,
    nama_produk VARCHAR(100) NOT NULL,
    harga       INT          NOT NULL,
    stok        INT          NOT NULL,
    PRIMARY KEY (id_produk),
    CONSTRAINT chk_produk_harga CHECK (harga >= 0),
    CONSTRAINT chk_produk_stok  CHECK (stok >= 0)
) ENGINE=InnoDB;
```

---

## 5. Akses Basis Data dari Program (OOP + Prepared Statement)

| Operasi | Method | Query |
|---|---|---|
| Read semua | `Model::getAll()` | `SELECT * FROM {tabel} ORDER BY {pk} ASC` |
| Read satu | `Model::getById($id)` | `SELECT * FROM {tabel} WHERE {pk} = :id` |
| Create | `Pengguna::create()` / `Produk::create()` | `INSERT INTO ... VALUES (:nama, :email)` |
| Update | `Pengguna::update()` / `Produk::update()` | `UPDATE ... SET ... WHERE {pk} = :id` |
| Delete | `Model::delete($id)` | `DELETE FROM {tabel} WHERE {pk} = :id` |
| Cek email unik | `Pengguna::emailExists()` | `SELECT COUNT(*) FROM pengguna WHERE email = :email AND id_pengguna <> :id` |

Nilai dari pengguna selalu dikirim lewat *placeholder* (`:nama`, `:id`, dst.), tidak pernah disambung langsung ke string SQL.
`{tabel}` dan `{pk}` berasal dari properti class, bukan dari input.

**Pemrograman terstruktur** terlihat di alur setiap halaman (urutan bersihkan → validasi → simpan → notifikasi, percabangan `if`, perulangan `foreach` untuk menampilkan tabel).
**Pemrograman berorientasi objek** terlihat di class `Database`, `Model`, `Pengguna`, `Produk`, `Validator`, `Flash` (lihat Class Diagram).
