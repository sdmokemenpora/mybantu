# Tech Stack MyBantu (Verified Base Knowledge)

> Seluruh versi dan komponen di bawah ini diverifikasi langsung dari `composer.json`, `package.json`, `config/*`, `docker/wazuh/docker-compose.yml`, dan environment runtime lokal.

## 1. Backend & Core Aplikasi
- **PHP:** `^8.3` (terpasang `8.3.30` via Laragon Windows)
- **Dependency Manager:** Composer (`2.10.1`)
- **Framework:** Laravel `^13.17` (`laravel/framework`)
- **Arsitektur:** MVC + Service Layer (`app/Services/BruteForceMonitor.php`)
- **Autentikasi (`config/auth.php`):** 3 session guard terpisah:
  - `web` → provider `users` (`App\Models\User` — Majikan)
  - `worker` → provider `workers` (`App\Models\Worker` — Mitra ART)
  - `admin` → provider `admins` (`App\Models\Admin` — Administrator)
- **Middleware & Keamanan (`bootstrap/app.php`):**
  - `$middleware->trustProxies(at: '*')`
  - CSRF protection (`validateCsrfTokens`, kecuali `midtrans/notification` dan `api/*`)
  - Redirect guest/authenticated berbeda untuk area `/admin*`, `/worker/*`, dan user biasa.

## 2. Frontend & UI
- **Template Engine:** Laravel Blade (`resources/views/layouts/app.blade.php`, `resources/views/layouts/admin.blade.php`)
- **Styling:** Tailwind CSS (`^4.0.0` di `package.json`, plus Tailwind CDN pada layout Blade)
- **Tipografi:** Google Fonts `Plus Jakarta Sans`
- **Bundler:** Vite `^8.0.0` + `laravel-vite-plugin ^3.1` + `@tailwindcss/vite ^4.0.0`

## 3. Database & Logging
- **Database Utama (Lokal):** MySQL (`127.0.0.1:3306`, database `mybantu`, dikelola via Laragon — bukan Windows Service; dump skema + data tersedia di `database/schema/mysql-schema.sql`)
- **Database Automated Test:** SQLite `:memory:` (skema tabel dibuat langsung oleh trait `tests/Concerns/CreatesTestSchema.php`)
- **Logging (`config/logging.php`):** Monolog
  - Channel `security`: driver `daily`, retensi 30 hari → `storage/logs/security-YYYY-MM-DD.log`
  - Channel `security_json`: driver `single`, `Monolog\Formatter\JsonFormatter` → `storage/logs/security-json.log`

## 4. Payment Gateway & Tunneling
- **Payment Gateway:** Midtrans Snap (`midtrans/midtrans-php`), konfigurasi di `config/services.php` (`services.midtrans.*`), mode default Sandbox (`MIDTRANS_IS_PRODUCTION=false`)
- **Public Tunneling (Demo & Webhook Lokal):** Ngrok (`v3.39.x`), target `ngrok http 8080` (melalui Nginx Reverse Proxy)

## 5. Server-Side Monitoring & SIEM (`docker/wazuh/`)
- **Container Engine:** Docker Desktop (`29.5.x`) + Docker Compose (`v5.1.x`, WSL2 Linux engine)
- **Web Server / Reverse Proxy:** `nginx:alpine` (`wazuh-mybantu.nginx-1`, port `8080:80` → `host.docker.internal:8000`)
- **SIEM Platform:** Wazuh Single-Node `v4.9.2`:
  - `wazuh.manager` (`wazuh/wazuh-manager:4.9.2`, port `1514`, `1515`, `514/udp`, `55000`)
  - `wazuh.indexer` (`wazuh/wazuh-indexer:4.9.2`, OpenSearch `2.13.0`, port `9200`, heap `-Xms768m -Xmx768m -XX:MaxDirectMemorySize=384m`)
  - `wazuh.dashboard` (`wazuh/wazuh-dashboard:4.9.2`, port `5601:5601`, HTTPS self-signed)

## 6. Testing, Simulasi & Version Control
- **Unit/Feature Test:** PHPUnit `^12.5.12` (`vendor/bin/phpunit`)
- **Simulasi & Otomasi:** Python `3.14` (`scripts/simulate_bruteforce.py` pure stdlib; `python-docx` tersedia untuk generasi `.docx`)
- **Version Control:** Git + GitHub (`https://github.com/sdmokemenpora/mybantu.git`, branch `main`)
