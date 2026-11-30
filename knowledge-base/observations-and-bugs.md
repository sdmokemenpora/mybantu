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
