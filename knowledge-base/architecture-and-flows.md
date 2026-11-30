# Arsitektur Aplikasi & Alur Kerja MyBantu

> Peta eksplisit komponen codebase yang telah diverifikasi dari `routes/web.php`, `app/Models/`, dan `app/Http/Controllers/`.

## 1. Peta Model (`app/Models/`)
- `User.php` — Majikan/pelanggan (termasuk kolom `saldo`, guard `web`)
- `Worker.php` — Mitra ART (status `AKTIF`/nonaktif, verifikasi `status_data`, guard `worker`)
- `Admin.php` — Administrator (method `isActive()`, role `Super Admin` dll., guard `admin`)
- `PriceWorker.php` — Daftar harga harian/mingguan milik worker
- `Transaction.php` — Pesanan & jadwal kerja harian (`id_transaksi` format `TRX-YYYYMMDD{workerId}{0001}`, multi-row per hari kerja)
- `Rating.php` — Rating & ulasan transaksi selesai
- `Province.php` & `Regency.php` — Data wilayah untuk filter & registrasi (`/api/wilayah/kabupaten`)
- `ContactMessage.php` — Pesan dari halaman `/contact`
- `SecurityLog.php` — Audit log autentikasi & brute force (`$timestamps = false`, tabel `security_logs`)

## 2. Peta Controller (`app/Http/Controllers/`)
- **Publik & Auth:**
  - `HomeController` — `/`, `/contact`
  - `AuthController` — `/login`, `/logout`, `/worker/logout`, `/register` (terintegrasi `BruteForceMonitor`)
  - `WorkerController` — `/product`, `/product/provinsi/{provinsi}`, `/product/worker/{id}`, `/register_seller`
- **Majikan (`middleware('auth:web')`):**
  - `UserProfileController` — `/profil`
  - `TransactionController` — `/transaksi`, `/order/{workerId}`, `/transaksi/bayar/{idTransaksi}`, `/transaksi/bayar/{idTransaksi}/finish`, `/ganti-metode`, `/saldo`, `/selesaikan`, `/rating`, `/cancel`
  - `MidtransCallbackController` — `POST /midtrans/notification` (bebas CSRF di `bootstrap/app.php`)
- **Worker (`middleware('auth:worker')`, prefix `/worker`):**
  - `WorkerDashboardController` — `/worker/profile`, `/worker/transaksi`, `/worker/pendapatan`
- **Admin (prefix `/admin`):**
  - `Admin\AdminAuthController` — `/admin/login`, `/admin/logout` (terintegrasi `BruteForceMonitor`)
  - `Admin\AdminDashboardController` — `/admin/dashboard`
  - `Admin\AdminWorkerController` — verifikasi & CRUD worker (`/admin/workers/*`)
  - `Admin\AdminUserController` — CRUD majikan (`/admin/users/*`)
  - `Admin\AdminBestController` — `/admin/best`
  - `Admin\AdminManagementController` — CRUD admin (`/admin/admins/*`)
  - `Admin\AdminSecurityLogController` — `/admin/security-logs` (`admin.security-logs.index`)

## 3. Alur Pemesanan & Pembayaran Midtrans Sandbox
1. Majikan login (`auth:web`) → memilih worker `AKTIF` → submit `POST /order/{workerId}` (`TransactionController::storeOrder`).
2. Sistem membuat `id_transaksi` dan menyimpan row jadwal sebanyak `jumlah_qty * (7 jika mingguan, 1 jika harian)` dengan `status_pembayaran = 'Belum Bayar'`, `konfirmasi = 'No'`, lalu redirect ke `/transaksi/bayar/{idTransaksi}`.
3. `TransactionController::showBayar` memanggil `Midtrans\Snap::getSnapToken()` dengan `order_id = "{id_transaksi}-{timestamp}"` (suffix timestamp mencegah error duplicate saat ganti metode). Channel diaktifkan: VA Bank, QRIS/GoPay/ShopeePay, dan Indomaret/Alfamart (`cstore`).
4. Status berubah menjadi `'Sudah Bayar'` melalui salah satu dari dua jalur:
   - Redirect callback frontend: `GET /transaksi/bayar/{idTransaksi}/finish` (`TransactionController::finishBayar`)
   - Webhook server-to-server: `POST /midtrans/notification` (`MidtransCallbackController::notification`) saat status `settlement` atau `capture` + `accept` (suffix `-timestamp` dibersihkan ke `TRX-...`).
5. Pesanan masuk tab `menunggu_konfirmasi` → Mitra ART menerima (`konfirmasi = 'Yes'`) → pekerjaan selesai dikonfirmasi Majikan (`/transaksi/{idTransaksi}/selesaikan`) → dana rekber siap dicairkan worker.

## 4. Batasan & *Quirks* Codebase (Wajib Diperhatikan Sebelum Menulis Kode/Test)
1. **Tidak ada `phpunit.xml` & `Tests\TestCase`:**
   - `composer.json` memiliki `"autoload-dev": { "psr-4": {} }` (kosong) dan root project tidak memiliki `phpunit.xml` / `phpunit.xml.dist`.
   - Oleh karena itu, test PHPUnit pada repo ini meng-extend `Illuminate\Foundation\Testing\TestCase` langsung dan dijalankan dengan:
     ```powershell
     $env:APP_ENV="testing"; $env:DB_CONNECTION="sqlite"; $env:DB_DATABASE=":memory:"; $env:CACHE_STORE="array"; $env:SESSION_DRIVER="array"; .\vendor\bin\phpunit --no-configuration --bootstrap vendor\autoload.php tests\Feature\BruteForceSimulationTest.php
     ```
2. **Migrasi MySQL-Only (`MODIFY COLUMN`):**
   - `database/migrations/2026_10_31_000001_modify_konfirmasi_in_transactions_table.php` memakai sintaks MySQL `ALTER TABLE transactions MODIFY COLUMN ...` yang akan error pada SQLite.
   - Saat menulis Feature Test dengan SQLite `:memory:`, hindari `RefreshDatabase` penuh — jalankan migrasi spesifik via `Artisan::call('migrate', ['--path' => ...])` di `setUp()`.
3. **Kredensial Default Seeder (`database/seeders/AdminSeeder.php`):**
   - Admin default: `admin@mybantu.id` / `admin123` (`Super Admin`, `AKTIF`).
4. **MySQL Laragon:**
   - Berjalan sebagai proses Laragon (bukan Windows Service). Jika `php artisan migrate` gagal dengan `SQLSTATE[HY000] [2002]`, pastikan MySQL sudah dinyalakan di Laragon.
