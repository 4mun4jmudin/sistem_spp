Berikut adalah rancangan struktur *database* (tabel dan tipe datanya) yang harus kamu buat:

### 1. Tabel User (Data Login)

**Tabel ini digunakan untuk menyimpan akun pengguna, baik itu Admin maupun Orang Tua siswa**^^.

| **Atribut**    | **Tipe Data** | **Keterangan**      |
| -------------------- | ------------------- | ------------------------- |
| **Id_user**    | INT(11)             | **Primary Key**     |
| **username**   | VARCHAR(50)         | Username pengguna         |
| **password**   | VARCHAR(255)        | Password                  |
| **role**       | ENUM                | Pilihan: admin, orang_tua |
| **created_at** | DATETIME            | Tanggal pembuatan akun    |

### 2. Tabel Siswa

**Tabel ini menyimpan data induk siswa yang bersekolah di SMA Al-Hikmah Cibatu**^^.

| **Atribut**     | **Tipe Data** | **Keterangan**                           |
| --------------------- | ------------------- | ---------------------------------------------- |
| **Id_siswa**    | INT(11)             | **Primary Key**                          |
| **nis**         | VARCHAR(20)         | Nomor Induk Siswa                              |
| **nama_siswa**  | VARCHAR(100)        | Nama siswa                                     |
| **kelas**       | VARCHAR(10)         | Kelas                                          |
| **Id_orangtua** | INT(11)             | **Foreign Key**(Berelasi ke `Id_user`) |
| **status**      | ENUM                | Pilihan: Aktif / Nonaktif                      |

### 3. Tabel Tagihan SPP

**Tabel ini digunakan oleh admin untuk meng-generate tagihan SPP bulanan per siswa**^^.

| **Atribut**    | **Tipe Data** | **Keterangan**                               |
| -------------------- | ------------------- | -------------------------------------------------- |
| **Id_tagihan** | INT(11)             | **Primary Key**                              |
| **Id_siswa**   | INT(11)             | **Foreign Key**(Berelasi ke tabel `Siswa`) |
| **Bulan**      | VARCHAR(15)         | Bulan tagihan (contoh: Januari)                    |
| **Tahun**      | YEAR                | Tahun tagihan (contoh: 2026)                       |
| **nominal**    | DECIMAL(10,2)       | Nominal SPP                                        |
| **status**     | ENUM                | Pilihan: Lunas / Belum Bayar                       |

### 4. Tabel Pembayaran

**Tabel ini mencatat setiap transaksi pembayaran yang diinput oleh orang tua**^^.

| **Atribut**           | **Tipe Data** | **Keterangan**                                 |
| --------------------------- | ------------------- | ---------------------------------------------------- |
| **Id_pembayaran**     | INT(11)             | **Primary Key**                                |
| **Id_tagihan**        | INT(11)             | **Foreign Key**(Berelasi ke tabel `Tagihan`) |
| **tanggal_bayar**     | DATE                | Tanggal pembayaran                                   |
| **metode_pembayaran** | VARCHAR(50)         | Metode: Transfer / Tunai                             |
| **jumlah_bayar**      | DECIMAL(10,2)       | Nominal yang dibayarkan                              |
| **status_pembayaran** | ENUM                | Pilihan: Berhasil / Gagal                            |

### 5. Tabel Riwayat Pembayaran SPP

**Tabel ini berfungsi sebagai log atau histori lengkap untuk memudahkan penelusuran data**^^.

| **Atribut**            | **Tipe Data** | **Keterangan**  |
| ---------------------------- | ------------------- | --------------------- |
| **id_riwayat**         | INT(11)             | **Primary Key** |
| **id_pembayaran**      | INT(11)             | **Foreign Key** |
| **id_siswa**           | INT(11)             | **Foreign Key** |
| **tanggal_pembayaran** | DATE                | Tanggal pembayaran    |
| **jumlah_pembayaran**  | DECIMAL(10,2)       | Jumlah pembayaran     |
| **status_pembayaran**  | VARCHAR(20)         | Status Pembayaran     |
| **keterangan**         | TEXT                | Catatan Pembayaran    |

### 6. Tabel Laporan Pembayaran

**Tabel ini digunakan admin untuk merekap data bulanan**^^.

| **Atribut**          | **Tipe Data** | **Keterangan**                   |
| -------------------------- | ------------------- | -------------------------------------- |
| **Id_laporan**       | INT(11)             | **Primary Key**                  |
| **periode**          | VARCHAR(20)         | Bulan & Tahun                          |
| **total_pembayaran** | DECIMAL(10,2)       | Total pembayaran yang masuk            |
| **tanggal_rekap**    | DATE                | Tanggal rekapitulasi                   |
| **Id_admin**         | INT(11)             | **Foreign Key**(Admin pengelola) |

### 7. Tabel Cetak Laporan

**Tabel log untuk mencatat aktivitas pencetakan laporan**^^.

| **Atribut**       | **Tipe Data** | **Keterangan**  |
| ----------------------- | ------------------- | --------------------- |
| **Id_cetak**      | INT(11)             | **Primary Key** |
| **Id_laporan**    | INT(11)             | **Foreign Key** |
| **tanggal_cetak** | DATE                | Tanggal file dicetak  |
| **format_file**   | VARCHAR(20)         | Format: PDF / Excel   |
| **keterangan**    | TEXT                | Catatan tambahan      |

---

### Pemetaan Relasi ( *Entity Relationship* )

**Biar kamu gampang saat bikin ***Foreign Key* di Laravel Migration nanti, ini ringkasan relasinya berdasarkan laporan^^:

* **Tabel Siswa** adalah pusatnya. Dia punya orang tua (`Id_orangtua` ambil dari tabel `User`), dan dia punya tagihan (`Id_siswa` di tabel `Tagihan`).
* **Tabel Tagihan** nyambung ke  **Tabel Pembayaran** . Satu tagihan dibayar lewat satu transaksi pembayaran.
* **Tabel Pembayaran** datanya akan masuk ke **Tabel Riwayat** dan direkap ke  **Tabel Laporan** .

Saran saya, waktu *setup* Laravel, utamakan bikin *migration* dengan urutan: `User` -> `Siswa` -> `Tagihan` -> `Pembayaran` -> `Riwayat` -> `Laporan` -> `Cetak`, supaya relasi  *foreign key* -nya tidak *error* karena tabel referensinya belum dibuat
