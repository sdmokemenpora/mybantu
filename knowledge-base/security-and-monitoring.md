# Sistem Keamanan & Dual-Layer Brute Force Monitoring

## 1. Lapisan Aplikasi (Admin-Side Laravel)
- **Service Utama:** `app/Services/BruteForceMonitor.php`
  - `MAX_ATTEMPTS_PER_ACCOUNT = 5` (decay `60` detik, key `login:account:{email}|{ip}`) → alasan `account_rate_limit_exceeded`
  - `MAX_ATTEMPTS_PER_IP = 15` (decay `60` detik, key `login:ip:{ip}`) → alasan `ip_rate_limit_exceeded`
  - Ketika batas terlewati: mengembalikan redirect dengan **HTTP `429`** dan menulis event `rate_limited`.
- **Event Types yang Dicatat:** `failed_login`, `rate_limited`, `inactive_account`, `login_success`.
- **Tiga Output Pencatatan:**
  1. Tabel MySQL `security_logs` (`App\Models\SecurityLog`) → ditampilkan di `/admin/security-logs` (`AdminSecurityLogController::index`).
  2. File harian `storage/logs/security-YYYY-MM-DD.log` (channel `security`).
  3. File JSON terstruktur `storage/logs/security-json.log` (channel `security_json`, `JsonFormatter`) → dibaca langsung oleh Wazuh.

## 2. Lapisan Server / SIEM (Docker Nginx + Wazuh v4.9.2)
- **Folder Stack:** `docker/wazuh/`
- **Nginx Reverse Proxy (`docker/wazuh/config/nginx/default.conf`):**
  - Port `8080:80` → `proxy_pass http://host.docker.internal:8000`
  - Mengaktifkan `set_real_ip_from` (`172.16.0.0/12`, `10.0.0.0/8`, `192.168.0.0/16`) + `real_ip_header X-Forwarded-For; real_ip_recursive on;` agar IP publik asli tercatat di `access.log` saat melewati `ngrok http 8080`.
  - Log ditulis ke `docker/wazuh/logs/nginx/access.log` & `error.log` (di-ignore di `.gitignore`).
- **Wazuh Manager (`docker/wazuh/config/wazuh_cluster/wazuh_manager.conf`):**
  - `vulnerability-detection` dinonaktifkan (`<enabled>no</enabled>`) demi efisiensi RAM lokal.
  - 3 `<localfile>` aktif:
    - `/var/log/mybantu-nginx/access.log` (`apache`)
    - `/var/log/mybantu-nginx/error.log` (`apache`)
    - `/var/log/mybantu-app/security-json.log` (`json`)
- **Custom Rule ID (`docker/wazuh/config/wazuh_cluster/local_rules.xml`):**
  - `100101` (Level 5): Nginx `POST /login` atau `/admin/login`.
  - `100102` (Level 10, `frequency="5"`, `timeframe="60"`, `same_source_ip`, MITRE `T1110`): Brute force di Nginx.
  - `100103` (Level 12, MITRE `T1110`): Nginx mengembalikan HTTP `429`.
  - `100201` (Level 5): Laravel JSON `failed_login`.
  - `100202` (Level 10, MITRE `T1110`): Laravel JSON `rate_limited`.
  - `100203` (Level 12, `frequency="5"`, `timeframe="60"`, `same_field=context.ip_address`, MITRE `T1110`): Korelasi brute force di aplikasi.
  - `100204` (Level 3): Laravel JSON `login_success`.
- **Wazuh Dashboard (`https://127.0.0.1:5601`):**
  - Kredensial default lokal: `admin` / `SecretPassword`.
  - Filter fokus MyBantu di Threat Hunting: `rule.groups: mybantu`.

## 3. Simulasi & Pengujian Otomatis
- **Feature Test:** `tests/Feature/BruteForceSimulationTest.php` (3 skenario: Single-Target User, Single-Target Admin, Password Spraying).
- **Skrip Simulasi HTTP:** `scripts/simulate_bruteforce.py` (stdlib Python 3 saja, otomatis mengekstrak CSRF `_token`, sudah menyertakan header `ngrok-skip-browser-warning: true`).
- **File sensitif di `.gitignore`:** `.env`, `*.log`, `/docker/wazuh/config/wazuh_indexer_ssl_certs/`, `/docker/wazuh/logs/`, `~$*.doc`, `~$*.docx`.
