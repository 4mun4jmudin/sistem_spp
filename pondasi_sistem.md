Berikut adalah ekstraksi konsep, isu, alur, dan kebutuhan sistem berdasarkan dokumen laporan SMA Al-Hikmah Cibatu:

### 1. Pemetaan Isu (Problem Statement)

Ini adalah masalah-masalah utama yang terjadi di lapangan sehingga sistem ini harus dibuat:

* **Administrasi Masih Manual:** Pembayaran SPP saat ini masih dicatat menggunakan buku administrasi dan arsip fisik^^^^^^^^.
* **Proses Rekapitulasi Lambat:** Pengelolaan data memakan waktu yang lama, bahkan butuh 2-3 hari hanya untuk merekap dan memverifikasi pembayaran bulanan^^^^^^^^.
* **Risiko Data Tinggi:** Rentan terhadap *human error* (kesalahan input) serta risiko dokumen fisik hilang atau rusak^^^^^^^^.
* **Pencarian Data Tidak Efisien:** Petugas kesulitan dan butuh waktu lama untuk menelusuri riwayat pembayaran siswa karena harus dicari satu per satu secara manual^^^^^^^^.
* **⚠️ Isu Kontradiksi Konsep di Dokumen:** Ada satu isu teknis di laporan ini yang harus kamu putuskan. **Pada bagian ** *Batasan Masalah* **, disebutkan bahwa sistem ****tidak membahas metode pembayaran daring melalui payment gateway** (pembayaran diinput manual oleh pengguna)^^. **Namun, pada tabel ** *Kebutuhan Fungsional* **, tertulis bahwa sistem mendukung ****integrasi API gateway (misalnya, Midtrans)**^^^^. Kamu harus menetapkan sejak awal apakah mau pakai *payment gateway* otomatis atau verifikasi manual dengan unggah bukti transfer.

### 2. Konsep Sistem (Solusi)

* **Sistem Berbasis Web:** Membangun Sistem Pembayaran SPP Online yang bisa diakses via *browser* kapan saja dan di mana saja^^^^^^^^.
* **Penerapan Algoritma Sequential Search:** Ini adalah nyawa dari fitur pencariannya. **Algoritma ini dipilih untuk mempercepat proses pencarian linear pada data siswa, riwayat pembayaran, dan tagihan**^^^^^^^^^^^^^^^^^^.
* **Metode Pengembangan RAD (Rapid Application Development):** Konsep pembangunannya menggunakan iterasi cepat (bikin prototipe, minta  *feedback* **, kembangkan), sehingga adaptif terhadap kebutuhan staf tata usaha**^^^^^^^^^^^^^^^^^^.

### 3. Kebutuhan Sistem (Requirements)

Sistem ini punya dua kelompok kebutuhan yang harus kamu penuhi saat  *coding* :

**A. Kebutuhan Fungsional (Fitur Inti)**

* **Admin:**
  * **Dapat mengelola data siswa dengan operasi CRUD (Create, Read, Update, Delete)**^^.
  * **Dapat mengelola dan membuat data tagihan SPP**^^^^^^^^.
  * **Dapat mencari data siswa menggunakan algoritma ***Sequential Search*^^^^.
  * **Dapat melihat, mengelola, serta mencetak laporan pembayaran (ekspor ke PDF atau Excel)**^^^^^^^^^^^^^^^^^^.
* **Orang Tua / Wali Siswa:**
  * **Dapat melihat tagihan dan status pembayaran SPP siswa secara ***real-time*^^^^^^^^.
  * **Dapat melakukan proses pembayaran SPP secara ***online*^^^^^^^^.

**B. Kebutuhan Non-Fungsional (Kualitas Sistem)**

* **Keamanan ( *Security* **):**** Sistem harus mengelola hak akses ( *role* **) pengguna dan melindungi keamanan ***login*^^.
* ***Usability* &  *Responsiveness* **:**** Antarmuka harus  *user-friendly* **, menarik, serta tata letaknya otomatis menyesuaikan berbagai ukuran layar perangkat (PC/HP)**^^^^^^^^.

### 4. Alur Kerja Utama ( *Main Flow* )

Berikut adalah gambaran *flow* proses bisnis untuk diimplementasikan ke logika  *backend* :

* **Alur Pembayaran oleh Orang Tua:** Orang tua *login* ke sistem **$\rightarrow$** Buka menu Pembayaran SPP **$\rightarrow$** Sistem menampilkan daftar tagihan bulanan **$\rightarrow$** Orang tua memilih metode pembayaran dan klik konfirmasi **$\rightarrow$** Sistem menyimpan data transaksi tersebut^^.
* **Alur Verifikasi Tagihan oleh Admin:** Admin *login*$\rightarrow$** Buka menu Kelola Tagihan SPP **$\rightarrow$** Memilih data pembayaran yang masuk **$\rightarrow$** Admin mengecek bukti bayar lalu klik "Setuju" atau "Tolak" **$\rightarrow$** Sistem memvalidasi dan meng-***update* status tagihan di *database* menjadi lunas atau gagal^^.
* **Alur Algoritma Pencarian ( *Sequential Search* **):**** Admin memasukkan kata kunci pencarian (misal: NIS atau Nama) **$\rightarrow$** Sistem mengambil seluruh data dari *database*$\rightarrow$** Sistem membandingkan kata kunci dengan data satu per satu dari urutan pertama **$\rightarrow$** Jika data cocok, langsung ditampilkan **$\rightarrow$** Jika proses iterasi sudah mencapai akhir dan tidak ada yang cocok, sistem menampilkan pesan "Data tidak ditemukan"**^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^.
* **Alur Cetak Laporan:** Admin masuk ke menu Laporan **$\rightarrow$** Sistem mengambil data transaksi dari *database*$\rightarrow$** Admin menekan tombol cetak **$\rightarrow$** Sistem memproses data menjadi format dokumen terstruktur (PDF/Excel) **$\rightarrow$** File siap diunduh**^^^^^^^^.

Dengan peta di atas, *flow* sistemnya sudah sangat jelas bro. Silakan dipelajari dulu alurnya!
