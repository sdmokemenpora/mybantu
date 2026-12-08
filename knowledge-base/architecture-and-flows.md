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
- **SOP Penyedia Jasa (`sop_*`, `worker_sop_*`, `worker_sanctions`):**
  - `SopSession.php` — 1 sesi SOP per `id_transaksi` + `work_date` (izin privasi, permintaan khusus, check-in/out GPS, status escrow 24 jam)
  - `SopEvidence.php` — Bukti foto/video kamera live (cap waktu, GPS, SHA-256, disk privat `local`, retensi 30 hari)
  - `SopTemplate.php` & `SopChecklistItem.php` — Template SOP standar (`Harian`/`Mingguan`) & item checklist per sesi termasuk permintaan khusus Majikan
  - `SopReworkRequest.php` — Komplain *"Ada yang kurang"* dari Majikan (*re-work* gratis)
  - `WorkerSopOnboarding.php` — Riwayat kuis SOP & tanda tangan digital Kode Etik ART
  - `WorkerSanction.php` — Sanksi bertingkat Mitra (`peringatan`, `suspend`, `blokir`)
  - `SopAudit.php` — Hasil audit acak kualitas SOP oleh Admin

## 2. Peta Controller (`app/Http/Controllers/`)
- **Publik & Auth:**
  - `HomeController` — `/`, `/contact` (menempelkan `distance_info` ke kartu ART saat lokasi pemesan diketahui)
  - `AuthController` — `/login`, `/logout`, `/worker/logout`, `/register` (terintegrasi `BruteForceMonitor`)
  - `WorkerController` — `/product`, `/product/provinsi/{provinsi}`, `/product/worker/{id}`, `/register_seller` (terintegrasi `LocationDistanceService` untuk perhitungan jarak `km`, estimasi waktu tiba, dan sorting `?sort=nearest|latest`)
  - `SopMediaController` — `GET /sop/evidence/{evidence}` (otorisasi privat: hanya Majikan pemilik, ART pemilik, atau Admin; `410 Gone` bila sudah auto-purge 30 hari)
- **Service (`app/Services/`):**
  - `BruteForceMonitor` — deteksi & pencatatan brute force login
  - `LocationDistanceService` — resolusi lokasi pemesan (GPS `?lat=&lng=`, pilihan manual `?origin=`, session `requester_location`, atau fallback profil Majikan `auth:web`), kalkulasi jarak jalan raya (Haversine × `1.25`), estimasi waktu tiba (`25 km/jam`), tier kedekatan, dan tautan rute Google Maps
  - `WorkerAvailabilityService` — alur pemesanan Date-First & Location-First: resolusi rentang tanggal (`booking_search` di query/session), deteksi `worker_id` yang tidak available pada rentang tanggal (transaksi aktif `konfirmasi = 'Yes'` atau `Sudah Bayar` menunggu konfirmasi), pre-fill form detail, dan proteksi anti-double-booking di `TransactionController::storeOrder()`
  - `SopWorkflowService` — inisialisasi sesi & checklist, check-in/out GPS, penyimpanan bukti privat, escrow gate `canReleaseEscrow()`, re-work, auto-approve 24 jam, dan purge retensi 30 hari
  - `WorkerSopLevelService` — kalkulasi otomatis Level ART (`Baru`, `Terpercaya`, `Pro`) & `sop_compliance_score`
- **Majikan (`middleware('auth:web')`):**
  - `UserProfileController` — `/profil`
  - `TransactionController` — `/transaksi`, `/order/{workerId}` (membuat `sop_sessions`), `/transaksi/bayar/*`, `/selesaikan`, `/rating`, `/cancel`
  - `CustomerSopReportController` — `/transaksi/{idTransaksi}/laporan-sop`, `/transaksi/{idTransaksi}/sop/approve`, `/transaksi/{idTransaksi}/sop/rework`, `/transaksi/riwayat-laporan`
  - `MidtransCallbackController` — `POST /midtrans/notification` (bebas CSRF di `bootstrap/app.php`)
- **Worker (`middleware('auth:worker')`, prefix `/worker`):**
  - `WorkerDashboardController` — `/worker/profile`, `/worker/transaksi` (gerbang onboarding/suspend pada `konfirmasi_iya`, escrow gate SOP pada `cairkanDana`), `/worker/pendapatan`
  - `WorkerSopController` — `/worker/transaksi/{idTransaksi}/sop` (Wizard 4 langkah + kamera live + IndexedDB offline queue)
  - `WorkerOnboardingController` — `/worker/onboarding` (kuis SOP 5 soal & tanda tangan digital Kode Etik)
- **Admin (prefix `/admin`):**
  - `Admin\AdminAuthController` — `/admin/login`, `/admin/logout` (terintegrasi `BruteForceMonitor`)
  - `Admin\AdminDashboardController` — `/admin/dashboard`
  - `Admin\AdminWorkerController` — verifikasi & CRUD worker (`/admin/workers/*`, termasuk verifikasi kontak darurat `/admin/workers/{id}/verify-emergency` sebagai syarat wajib sebelum menyetujui status verifikasi mitra)
  - `Admin\AdminUserController` — CRUD majikan (`/admin/users/*`)
  - `Admin\AdminBestController` — `/admin/best`
  - `Admin\AdminManagementController` — CRUD admin (`/admin/admins/*`)
  - `Admin\AdminSecurityLogController` — `/admin/security-logs` (`admin.security-logs.index`)
  - `Admin\AdminSopAuditController` — `/admin/sop-audits` (audit acak kualitas SOP & sanksi bertingkat)
- **Scheduled Artisan Commands (`routes/console.php`):**
  - `sop:auto-approve` (tiap jam) — menyetujui otomatis sesi SOP >24 jam tanpa komplain terbuka
  - `sop:purge-expired-evidence` (tiap hari) — menghapus file media bukti >30 hari sesuai kebijakan privasi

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
   - Oleh karena itu, test PHPUnit pada repo ini meng-extend `Illuminate\Foundation\Testing\TestCase` langsung, memakai trait `tests/Concerns/CreatesTestSchema.php` untuk membuat skema tabel di SQLite `:memory:`, dan dijalankan dengan:
     ```powershell
     $env:APP_ENV="testing"; $env:DB_CONNECTION="sqlite"; $env:DB_DATABASE=":memory:"; $env:CACHE_STORE="array"; $env:SESSION_DRIVER="array"; php -d extension=gd vendor\phpunit\phpunit\phpunit --no-configuration --bootstrap vendor\autoload.php tests\Feature
     ```
2. **Skema & Data MySQL Terpusat (`database/schema/mysql-schema.sql`):**
   - Seluruh skema tabel dan data awal telah dimigrasikan ke MySQL (`mybantu`) serta diekspor ke `database/schema/mysql-schema.sql`; file `.php` di `database/migrations/` dan file di `database/seeders/` telah dihapus agar repositori bersih.
   - Daftar template SOP standar fallback berada di `App\Models\SopTemplate::defaultTemplates()`.
3. **Kredensial Default Seeder (`admins` di `mysql-schema.sql`):**
   - Admin default: `admin@mybantu.id` / `admin123` (`Super Admin`, `AKTIF`).
4. **MySQL Laragon:**
   - Berjalan sebagai proses Laragon (bukan Windows Service). Jika `php artisan migrate` gagal dengan `SQLSTATE[HY000] [2002]`, pastikan MySQL sudah dinyalakan di Laragon.
