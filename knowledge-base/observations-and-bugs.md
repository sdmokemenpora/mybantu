# Log Observasi & Bug Fixing (Berbasis Bukti Eksplisit)

> **Aturan Pencatatan:** Setiap entri WAJIB mencantumkan bukti eksplisit dari kode (`path:baris`) atau output perintah/log nyata, akar masalah yang terbukti, perubahan minimal yang dilakukan, dan hasil verifikasi. Dilarang menulis asumsi tanpa bukti.

---

## Template Entri Baru

```markdown
## [YYYY-MM-DD] Judul Singkat Observasi / Bug
- **Gejala:** (Apa yang diamati secara faktual)
- **Bukti Eksplisit:** (`path/file:line` atau pesan error/log verbatim)
- **Akar Masalah:** (Penyebab pasti berdasarkan bukti di atas)
- **Perbaikan:** (File yang diubah dan ringkasan perubahannya)
- **Verifikasi:** (Perintah uji yang dijalankan dan output lulusnya)
```

---

## [2026-11-18] PHPUnit `RefreshDatabase` Gagal pada SQLite karena `MODIFY COLUMN`
- **Gejala:** Menjalankan `BruteForceSimulationTest` dengan `RefreshDatabase` pada SQLite `:memory:` gagal pada semua test (3 errors).
- **Bukti Eksplisit:**
  - Error: `SQLSTATE[HY000]: General error: 1 near "MODIFY": syntax error (Connection: sqlite, Database: :memory:, SQL: ALTER TABLE transactions MODIFY COLUMN konfirmasi VARCHAR(20) NOT NULL DEFAULT 'No')`
  - Sumber: `database/migrations/2026_10_31_000001_modify_konfirmasi_in_transactions_table.php:17`
  - Selain itu, root project tidak memiliki `phpunit.xml` dan `composer.json` memiliki `"autoload-dev": { "psr-4": {} }`, sehingga `Tests\TestCase` tidak ditemukan.
- **Akar Masalah:** Migrasi lama memakai raw MySQL syntax `MODIFY COLUMN` yang tidak didukung SQLite, dan `tests/TestCase.php` belum ada.
- **Perbaikan:** `tests/Feature/BruteForceSimulationTest.php` meng-extend `Illuminate\Foundation\Testing\TestCase` langsung dan hanya menjalankan 4 migrasi yang dibutuhkan (`users`, `workers`, `admins`, `security_logs`) melalui `Artisan::call('migrate', ['--path' => ...])`.
- **Verifikasi:** `vendor\bin\phpunit --no-configuration --bootstrap vendor\autoload.php tests\Feature\BruteForceSimulationTest.php` → `passed` (3/3 tests, 33 assertions).

## [2026-11-21] `wazuh.indexer` Gagal Start dengan `OutOfMemoryError` Direct Buffer Memory
- **Gejala:** Container `wazuh-wazuh.indexer-1` restart berulang kali dan `wazuh.dashboard` mengembalikan HTTP `503`.
- **Bukti Eksplisit:**
  - `docker logs wazuh-wazuh.indexer-1`: `Likely root cause: java.lang.OutOfMemoryError: Cannot reserve 291650519 bytes of direct buffer memory (allocated: 1, limit: 268435456)`
  - Penyebab pada `docker/wazuh/docker-compose.yml`: `OPENSEARCH_JAVA_OPTS=-Xms512m -Xmx512m` otomatis menetapkan `MaxDirectMemorySize` = 256 MB (`268435456` bytes), lebih kecil dari kebutuhan `OpenSearchSecurityPlugin` (~291 MB).
- **Akar Masalah:** Direct buffer memory JVM OpenSearch kurang ~23 MB saat inisialisasi Security Plugin.
- **Perbaikan:** Mengubah `docker/wazuh/docker-compose.yml` menjadi `OPENSEARCH_JAVA_OPTS=-Xms768m -Xmx768m -XX:MaxDirectMemorySize=384m` dan menonaktifkan `vulnerability-detection` di `docker/wazuh/config/wazuh_cluster/wazuh_manager.conf`.
- **Verifikasi:** `https://127.0.0.1:9200/_cluster/health` → `status: "green"` (`active_shards_percent_as_number: 100.0`) dan `https://127.0.0.1:5601/app/login` → `HTTP 200`.

## [2026-11-22] Nginx `error.log` Mencatat `101: Network unreachable` untuk IPv6 `host.docker.internal`
- **Gejala:** Muncul event error Nginx di Wazuh saat membuka `/admin/dashboard` meskipun tidak ada serangan.
- **Bukti Eksplisit:**
  - Log Nginx: `connect() to [fdc4:f303:9324::254]:8000 failed (101: Network unreachable) while connecting to upstream ... request: "GET /favicon.ico HTTP/1.1"`
- **Akar Masalah:** Pada Docker Desktop Windows, `host.docker.internal` me-resolve ke IPv6 dan IPv4; Nginx sempat mencoba IPv6 sebelum otomatis fallback ke IPv4 (Laravel berjalan pada IPv4 `0.0.0.0:8000`).
- **Status / Mitigasi:** Dikonfirmasi bukan serangan keamanan; gunakan filter `rule.groups: mybantu` di Wazuh Threat Hunting agar fokus pada alert MyBantu.

## [2026-11-22] Simulasi via Ngrok Memerlukan Bypass Warning & Real-IP Forwarding di Nginx
- **Gejala:** Pada ngrok free tier, request non-browser rawan dicegat halaman interstitial HTML dan Nginx mencatat IP gateway Docker (`172.21.0.1`) alih-alih IP publik penyerang.
- **Bukti Eksplisit:** `scripts/simulate_bruteforce.py` sebelumnya tidak mengirim header `ngrok-skip-browser-warning`, dan `docker/wazuh/config/nginx/default.conf` belum memiliki `real_ip_header`.
- **Perbaikan:**
  - Menambahkan header `"ngrok-skip-browser-warning": "true"` di `scripts/simulate_bruteforce.py`.
  - Menambahkan `set_real_ip_from` + `real_ip_header X-Forwarded-For; real_ip_recursive on;` di `docker/wazuh/config/nginx/default.conf`.
- **Verifikasi:** `python -m py_compile scripts\simulate_bruteforce.py`, `docker exec wazuh-mybantu.nginx-1 nginx -t` (`syntax is ok`), dan `curl https://backdrop-rush-perpetual.ngrok-free.dev/login` (`HTTP 200`).

## [2026-11-24] Redesign Anti-Slop & Perbaikan Integritas Data Halaman Utama (`home.blade.php`)
- **Gejala:** Halaman beranda menampilkan rating `5.0` palsu bagi worker tanpa ulasan, mengklaim `4.9 / 5.0` secara hardcoded, menampilkan 3 dari 4 worker berstatus `Sedang Verifikasi` di bawah klaim *"data terverifikasi"*, mengulang copywriting 4x, serta penuh elemen AI-slop (`animate-pulse`, `blur-3xl`, emoji OS, dan widget simulasi fiktif).
- **Bukti Eksplisit:**
  - `app/Http/Controllers/HomeController.php:14-26`: Query tidak memprioritaskan `status_data = 'sudah terverifikasi'` dan tidak menghitung statistik nyata dari DB.
  - `resources/views/home.blade.php:146, 455`: Hardcoded `4.9 / 5.0` dan fallback `'5.0'` saat `$avgRating == 0`.
  - Query DB `workers`: hanya 1 dari 6 worker aktif (`Budi`) berstatus `sudah terverifikasi`.
- **Akar Masalah:** Template beranda dibangun dengan angka & widget statis tanpa terhubung ke metrik nyata, serta menumpuk dekorasi generik AI.
- **Perbaikan:**
  - `app/Http/Controllers/HomeController.php`: Memprioritaskan worker `sudah terverifikasi` di urutan pertama dan mengirim `$stats` nyata dari database (`active_workers`, `verified_workers`, `provinces_count`, `review_count`, `avg_rating`).
  - `resources/views/home.blade.php` & `resources/views/layouts/app.blade.php`: Menghapus fallback `'5.0'` (diganti `Mitra Baru` bila 0 ulasan), menghapus 4 kartu stats redundant, widget palsu, emoji OS, `animate-pulse`/`animate-ping`, gradient klise, duplikasi harga kartu worker, menaikkan katalog worker ke posisi #2, dan mengubah blok Rekber menjadi light editorial section.
- **Verifikasi:** `php -l app/Http/Controllers/HomeController.php`, `php artisan view:clear`, HTTP `GET /` (`200`), PHPUnit test, dan verifikasi visual screenshot desktop & mobile.

## [2026-11-30] Sinkronisasi Update UI/UX & Migrasi Baru dari Fork `12250142-rayhan/mybantu`
- **Gejala:** Repo fork `12250142-rayhan/mybantu` memiliki branch baru `update-ui-mybantu` (`629cc0e Update New skin UI/UX MyBantu`) berupa orphan commit (*no merge base*) berisi perombakan penuh UI/UX, aset gambar baru (`public/images/*`), `laravel/boost`, serta 3 migrasi baru (`2026_11_29_000001..000003`).
- **Bukti Eksplisit:**
  - `git diff --stat origin/main rayhan/update-ui-mybantu`: 45 file berubah, tetap mempertahankan `BruteForceMonitor` pada `AuthController.php` & `AdminAuthController.php` serta seluruh stack `docker/wazuh/`.
  - 3 migrasi baru: `add_kecamatan_to_workers_table`, `add_tipe_pekerjaan_to_price_worker_table`, `add_id_transaksi_to_ratings_table`.
- **Perbaikan / Integrasi:** Menerapkan 45 file dari `rayhan/update-ui-mybantu` ke branch `main` lokal sambil mempertahankan `knowledge-base/`, `.agents/rules/knowledge-base-and-evidence.md`, dan blok `<mybantu-knowledge-base-rules>` pada `AGENTS.md` & `CLAUDE.md`, lalu menjalankan `composer install`, `php artisan migrate --force`, dan verifikasi test.

## [2026-11-30] Fitur Jarak & Estimasi Waktu Tempuh ART ke Lokasi Pemesan
- **Kebutuhan / Gejala:** Halaman katalog ART (`/product`, `/product/provinsi/{slug}`) dan detail profil ART (`/product/worker/{id}`) belum menampilkan jarak (`km`) maupun estimasi waktu tiba menuju lokasi pemesan, sehingga pemesan tidak bisa menilai mitra mana yang paling cepat sampai.
- **Bukti Eksplisit:**
  - Skema tabel `workers` (`provinsi`, `kabupaten`, `kecamatan`, `alamat_lengkap`) dan `users` (`provinsi`, `kabupaten`, `alamat_lengkap`) belum menyimpan kolom `latitude`/`longitude`.
  - `app/Http/Controllers/WorkerController.php` (`index`, `showByProvinsi`, `show`) sebelumnya hanya mengurutkan worker dengan `latest()`.
- **Implementasi:**
  - Membuat `app/Services/LocationDistanceService.php` dengan pemetaan koordinat kecamatan Jabodetabek, kota/kabupaten, dan provinsi Indonesia; resolusi lokasi pemesan via GPS (`?lat=&lng=`), area manual (`?origin=`), session `requester_location`, dan fallback domisili profil Majikan (`auth:web`); perhitungan jarak jalan raya (`Haversine × 1.25`), estimasi waktu tempuh motor (`25 km/jam`), tier kedekatan, serta link rute Google Maps.
  - Menghubungkan `LocationDistanceService` pada `app/Http/Controllers/WorkerController.php` (`index`, `showByProvinsi`, `show`) dan `app/Http/Controllers/HomeController.php` (`index`).
  - Memperbarui `resources/views/partials/worker-card.blade.php` (badge jarak, estimasi tiba, dan label `Tercepat`), menambah `resources/views/partials/requester-location-bar.blade.php` (tombol GPS, dropdown area pemesan, sort `Terdekat & Tercepat Sampai` / `Terbaru`), dan memperbarui `resources/views/product/index.blade.php`, `resources/views/product/provinsi.blade.php`, serta `resources/views/product/detail.blade.php` (kartu Estimasi Jarak & Waktu Tempuh + tombol Google Maps).
- **Verifikasi:**
  - `php -l` pada `LocationDistanceService.php`, `WorkerController.php`, `HomeController.php` → 0 syntax error.
  - `tests/Feature/WorkerDistanceTest.php` → `4/4 passed, 29 assertions`.
  - `tests/Feature/BruteForceSimulationTest.php` → `3/3 passed, 33 assertions`.

## [2026-11-30] Implementasi Sistem SOP Penyedia Jasa Lengkap (Fase 1–3) & Penutupan Celah Escrow
- **Kebutuhan / Temuan Bukti Eksplisit:**
  - `app/Http/Controllers/WorkerDashboardController.php:479-524` sebelumnya langsung mengubah `status_selesai = 'Selesai'` saat ART menekan `selesai_kerja` dan `cairkanDana()` langsung mencairkan dana tanpa bukti kerja maupun konfirmasi Majikan.
  - Dokumen brainstorming `SOP Penyedia Jasa myBantu Ide Pengembangan.md` membutuhkan sistem bukti kerja foto/video kamera live, checklist digital, permintaan khusus, re-work gratis, privasi & retensi 30 hari, mode offline, onboarding kuis & kode etik digital, level ART, sanksi bertingkat, dan audit acak Admin.
- **Implementasi:**
  - **Migrasi & Model:** `2026_12_01_000001..000003` (`sop_sessions`, `sop_evidences`, `sop_templates`, `sop_checklist_items`, `sop_rework_requests`, `worker_sop_onboardings`, `worker_sanctions`, `sop_audits`, serta kolom governance SOP pada `workers`), 8 Model baru, dan `Database\Seeders\SopTemplateSeeder`.
  - **Service & Privasi:** `SopWorkflowService`, `WorkerSopLevelService`, dan `SopMediaController` (disk privat `local` + otorisasi ketat per pemilik order/Admin + `410 Gone` setelah auto-purge 30 hari).
  - **Sisi ART:** `WorkerSopController`, `resources/views/worker/sop-wizard.blade.php` (1 layar per langkah, kamera live WebRTC anti-galeri dengan watermark timestamp+GPS, video walk-through maks 15 detik), `public/js/sop-offline-queue.js` (IndexedDB auto-sync), serta `WorkerOnboardingController` & `resources/views/worker/onboarding.blade.php` (kuis 5 soal + TTD Kode Etik digital sebagai syarat terima order).
  - **Sisi Majikan & Escrow Gate:** `CustomerSopReportController`, `resources/views/product/sop-report.blade.php`, `resources/views/product/sop-history.blade.php`, integrasi preferensi privasi & permintaan khusus di `product/detail.blade.php`, serta penegakan `canReleaseEscrow()` pada `WorkerDashboardController::cairkanDana()`.
  - **Sisi Admin & Otomasi:** `AdminSopAuditController`, `resources/views/admin/sop/audits.blade.php`, serta Artisan command `sop:auto-approve` (tiap jam) & `sop:purge-expired-evidence` (tiap hari) di `routes/console.php`.
- **Verifikasi:**
  - `php -l` seluruh file PHP terkait → 0 syntax error.
  - `tests/Feature/SopProviderSystemTest.php` → `2/2 passed, 72 assertions`.
  - `tests/Feature/WorkerDistanceTest.php` → `4/4 passed, 29 assertions`.
  - `tests/Feature/BruteForceSimulationTest.php` → `3/3 passed, 33 assertions`.

## [2026-12-01] Perbaikan Proses Bisnis Pemesanan: Pilih Tanggal → Pilih Lokasi → Hanya ART Available & Terdekat
- **Kebutuhan / Temuan Bukti Eksplisit:**
  - `app/Http/Controllers/WorkerController.php:456-487` sebelumnya menampilkan seluruh worker `AKTIF` tanpa mengecek overlap jadwal di tabel `transactions`, dan `TransactionController::storeOrder()` tidak memvalidasi bentrok jadwal di backend sehingga rawan *double-booking* & refund.
- **Implementasi:**
  - Membuat `app/Services/WorkerAvailabilityService.php` (`resolveBookingSearch`, `getUnavailableWorkerIds`, `isWorkerAvailable`, `getBookedDatesForWorker`) sebagai *single source of truth* ketersediaan tanggal (memblokir transaksi `konfirmasi = 'Yes'` maupun `Sudah Bayar` yang masih menunggu konfirmasi ART, serta worker `suspended_until > now()`).
  - Memperbarui `WorkerController` (`index`, `showByProvinsi`, `show`) agar `/product` menerapkan alur bertahap **1. Pilih Tanggal & Durasi → 2. Pilih Lokasi (GPS/Area) → 3. Hanya tampilkan ART available & otomatis diurutkan jarak terdekat (`sort=nearest`)**.
  - Memperbarui `TransactionController::storeOrder()` dengan validasi anti-double-booking di sisi server dan `HomeController::index()` + `home.blade.php`, `product/index.blade.php`, `partials/worker-card.blade.php`, serta `product/detail.blade.php` (pre-fill tanggal/durasi otomatis + daftar tanggal terisi).
- **Verifikasi:**
  - `php -l` pada seluruh PHP terkait → 0 syntax error.
  - `tests/Feature/WorkerAvailabilityBookingTest.php` → `3/3 passed`.
  - `tests/Feature/WorkerDistanceTest.php` → `4/4 passed, 29 assertions`.
  - `tests/Feature/SopProviderSystemTest.php` → `2/2 passed, 72 assertions`.
  - `tests/Feature/BruteForceSimulationTest.php` → `3/3 passed, 33 assertions`.

## [2026-12-07] Seeder Snapshot Lengkap Database Lokal & Migrasi Idempotent Tabel Legacy
- **Kebutuhan / Temuan Bukti Eksplisit:**
  - Rekan kerja membutuhkan seeder yang mereplikasi seluruh kondisi simulasi database lokal saat ini (`admins: 1`, `users: 3`, `workers: 9`, `price_worker: 17`, `transactions: 36`, `ratings: 2`, `worker_sop_onboardings: 1`, `sop_sessions: 1`, `sop_checklist_items: 8`, `sop_evidences: 9`, `sop_audits: 1`, `security_logs: 137`, plus data wilayah & template SOP).
  - Pemeriksaan `database/migrations/` membuktikan tabel legacy `price_worker` dan `ratings` sebelumnya belum memiliki migrasi `CREATE TABLE`, sehingga `php artisan migrate --seed` pada database kosong baru akan gagal.
- **Implementasi:**
  - Membuat migrasi idempotent `database/migrations/2026_10_18_000001_create_price_worker_and_ratings_tables.php` (`if (!Schema::hasTable(...))`).
  - Mengekspor snapshot JSON seluruh 15 tabel aplikasi ke `database/seeders/data/local_simulation_snapshot.json` (146,3 KB).
  - Membuat `database/seeders/LocalSimulationSnapshotSeeder.php` (idempotent `updateOrInsert`, otomatis menyalin foto contoh dari `public/images/` bila file `uploads/foto/*` atau `sop_evidence/*` belum ada di storage lokal rekan kerja) dan mendaftarkannya bersama `ProvinceRegencySeeder`, `AdminSeeder`, dan `SopTemplateSeeder` di `database/seeders/DatabaseSeeder.php`.
- **Verifikasi:**
  - Diuji pada database MySQL kosong baru (`mybantu_seed_verify`): 24/24 migrasi lulus, `php artisan db:seed --force` dijalankan 2x berturut-turut (idempotent, 0 error), seluruh jumlah baris cocok 1:1 dengan database lokal.

## [2026-12-08] Konsolidasi Database ke MySQL (`mybantu`), Dump `mysql-schema.sql`, & Pembersihan File Migrasi/Seeder
- **Gejala:** Menjalankan `php artisan migrate --force` gagal dengan `SQLSTATE[HY000]: General error: 1 near "MODIFY": syntax error (Connection: sqlite, Database: .../database.sqlite)` karena `.env` belum ada sehingga Laravel memakai default `sqlite`, sementara `2026_10_31_000001_modify_konfirmasi_in_transactions_table.php` memakai sintaks MySQL `MODIFY COLUMN`. Pengguna juga meminta seluruh struktur & data langsung disimpan di MySQL + dump `.sql` tunggal dan menghapus file `.php`/`.json` di `database/migrations/` dan `database/seeders/`.
- **Bukti Eksplisit:**
  - `.env` belum tersedia di root project dan `.env.example:23` sebelumnya memakai `DB_CONNECTION=sqlite`.
  - `app/Services/SopWorkflowService.php:13,622` sebelumnya mereferensikan `Database\Seeders\SopTemplateSeeder::defaultTemplates()`.
  - `tests/Feature/*.php` sebelumnya memanggil `Artisan::call('migrate', ['--path' => 'database/migrations/...'])`.
- **Perbaikan:**
  - Mengubah `.env.example` dan membuat `.env` agar mengarah ke MySQL (`127.0.0.1:3306`, `DB_DATABASE=mybantu`, `DB_USERNAME=root`), menghasilkan `APP_KEY`, dan menghapus `database/database.sqlite`.
  - Menjalankan `php artisan migrate --force` dan `php artisan db:seed --force` ke MySQL `mybantu`, lalu mengekspor skema + data lengkap ke `database/schema/mysql-schema.sql` (`112.058` bytes, 26 tabel).
  - Memindahkan `defaultTemplates()` ke `app/Models/SopTemplate.php` dan memperbarui `app/Services/SopWorkflowService.php`.
  - Memindahkan pembuatan skema uji SQLite `:memory:` ke `tests/Concerns/CreatesTestSchema.php` dan memperbarui keempat test di `tests/Feature/`.
  - Menghapus seluruh file di `database/migrations/` (24 file `.php`) dan `database/seeders/` (5 file `.php` + `data/local_simulation_snapshot.json`).
- **Verifikasi:**
  - Uji import `database/schema/mysql-schema.sql` ke DB MySQL sementara `mybantu_verify_tmp`: 26 tabel terbuat (`workers: 9`, `transactions: 42`, `sop_templates: 14`), 0 error.
  - `php artisan migrate --force` pada MySQL `mybantu` → `INFO Nothing to migrate.`
  - `php -d extension=gd vendor\phpunit\phpunit\phpunit --no-configuration --bootstrap vendor\autoload.php tests\Feature` → `12/12 passed, 151 assertions` (catatan: ekstensi `gd` perlu diaktifkan di `php.ini` Laragon agar `UploadedFile::fake()->image()` pada `SopProviderSystemTest` tidak memerlukan flag `-d extension=gd`).

## [2026-12-08] Fitur Kontak Darurat Mitra untuk Keamanan Verifikasi Pendaftaran
- **Kebutuhan / Temuan:** Pendaftaran Mitra ART (`/register_seller`) belum mengumpulkan nomor kontak darurat keluarga/penjamin sebagai lapisan keamanan verifikasi Mitra.
- **Implementasi:**
  - **MySQL & Dump:** Menambahkan 5 kolom pada tabel `workers` di MySQL `mybantu` (`emergency_contact_name`, `emergency_contact_relation`, `emergency_contact_phone`, `emergency_contact_verified_at`, `emergency_contact_verified_by`), mengekspor ulang `database/schema/mysql-schema.sql`, serta memperbarui `tests/Concerns/CreatesTestSchema.php`.
  - **Model & Validasi (`app/Models/Worker.php`):** Menambahkan konstanta `EMERGENCY_CONTACT_RELATIONS`, helper `normalizePhoneNumber()`, `isEmergencyPhoneDifferent()`, `emergencyPhoneRule()`, `hasEmergencyContact()`, `hasVerifiedEmergencyContact()`, `emergencyWhatsappUrl()`, dan relasi `emergencyVerifiedByAdmin()`.
  - **Pendaftaran (`/register_seller`):** Memperbarui `resources/views/auth/register_seller.blade.php` dan `app/Http/Controllers/WorkerController.php::storeSeller()` agar mewajibkan nama, hubungan, dan nomor HP/WA darurat yang berbeda dari nomor utama pendaftar (termasuk beda format `08...` vs `+628...`).
  - **Profil Mitra (`/worker/profile`):** Memperbarui `resources/views/worker/profile.blade.php` dan `app/Http/Controllers/WorkerDashboardController.php::updateProfile()` agar Mitra dapat melihat/mengubah kontak darurat, dengan reset otomatis `emergency_contact_verified_at` & `emergency_contact_verified_by` bila data kontak darurat berubah.
  - **Panel Admin & Privasi Publik:** Menambahkan route `POST /admin/workers/{id}/verify-emergency` (`AdminWorkerController::verifyEmergency`), mewajibkan `hasVerifiedEmergencyContact()` sebelum Admin dapat menyetujui status verifikasi Mitra (`updateVerification` & `update`), menambahkan UI + tombol WhatsApp di `admin/workers/verify.blade.php`, `show.blade.php`, dan `edit.blade.php`, serta menampilkan badge privat `Kontak Darurat Terverifikasi` di `resources/views/product/detail.blade.php` tanpa mengekspos nomor/nama kontak darurat ke publik.
- **Verifikasi:**
  - `php -l` pada seluruh file PHP yang diubah → 0 syntax error.
  - `php artisan view:clear` → `Compiled views cleared successfully.`
  - `php -d extension=gd vendor\phpunit\phpunit\phpunit --no-configuration --bootstrap vendor\autoload.php tests\Feature` → `15/15 passed, 194 assertions` (termasuk 3 test baru di `tests/Feature/WorkerEmergencyContactTest.php`).
