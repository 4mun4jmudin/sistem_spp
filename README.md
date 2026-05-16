# SPPku - Sistem Pembayaran SPP Online SMA Al-Hikmah Cibatu

Sistem manajemen pembayaran SPP berbasis web yang dikembangkan menggunakan Laravel. Dirancang untuk memudahkan administrasi sekolah dalam mengelola tagihan dan membantu orang tua dalam melakukan pembayaran serta memantau riwayat transaksi secara real-time.

## 🚀 Fitur Utama
- **Multi-User Role:** Akses terpisah untuk Admin (Manajemen) dan Orang Tua (Pembayaran).
- **Manajemen Siswa:** CRUD data siswa beserta otomatisasi pembuatan akun orang tua.
- **Sistem Tagihan:** Generate tagihan SPP bulanan secara massal untuk seluruh siswa aktif.
- **Verifikasi Pembayaran:** Upload bukti transfer oleh orang tua dan verifikasi instan oleh admin.
- **Algoritma Sequential Search:** Pencarian data siswa menggunakan algoritma linear search murni di sisi backend.
- **Laporan & PDF:** Rekapitulasi bulanan otomatis dan cetak laporan format PDF.
- **Auto-Refresh:** Update data otomatis tanpa perlu refresh halaman (Polling).

## 🛠️ Tech Stack
- **Backend:** PHP 8.2+ & Laravel 12
- **Frontend:** Blade Templating, Bootstrap 5, CSS3, JavaScript
- **Database:** MySQL
- **Tooling:** Vite, DomPDF

## ⚙️ Instalasi Lokal
1. Clone repository:
   ```bash
   git clone https://github.com/4mun4jmudin/sistem_spp.git
   ```
2. Install dependencies:
   ```bash
   composer install
   npm install && npm run build
   ```
3. Setup Environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Database Migration & Seed:
   ```bash
   php artisan migrate --seed
   ```
5. Run server:
   ```bash
   php artisan serve
   ```

---
**Developed by Antigravity (Advanced Agentic Coding AI)**
