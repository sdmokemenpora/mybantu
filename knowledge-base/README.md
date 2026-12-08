# MyBantu Knowledge Base

Folder ini adalah **sumber kebenaran utama (Single Source of Truth)** mengenai arsitektur, tech stack, alur kerja, sistem keamanan, serta catatan observasi & bug fixing pada aplikasi **MyBantu**.

## Daftar Dokumen

1. [tech-stack.md](tech-stack.md) — Pemetaan versi runtime, framework, frontend, database, payment gateway, Docker/Nginx/Wazuh, dan tools testing.
2. [architecture-and-flows.md](architecture-and-flows.md) — Daftar eksplisit Model, Controller, Guard Autentikasi, alur pemesanan & Midtrans Sandbox, serta catatan teknis khusus (*quirks*) codebase.
3. [security-and-monitoring.md](security-and-monitoring.md) — Dokumentasi sistem *Dual-Layer Brute Force Monitoring* (Laravel `BruteForceMonitor` + Panel Admin + Docker Nginx + Wazuh SIEM v4.9.2).
4. [observations-and-bugs.md](observations-and-bugs.md) — Log observasi, *root cause*, dan riwayat *bug fixing* berbasis bukti eksplisit dari kode dan output nyata.

## Aturan Pemeliharaan Knowledge Base

- **Baca di awal setiap sesi baru:** Agent wajib membaca dokumen yang relevan di folder ini sebelum menulis atau mengubah kode.
- **Jangan pernah menebak:** Knowledge base adalah peta awal; sebelum mengedit file, selalu verifikasi langsung isi file sumber aktualnya.
- **Selalu perbarui setelah perubahan signifikan:** Jika ada penambahan tabel, route, dependency, rule Wazuh, atau temuan bug baru, segera perbarui dokumen terkait dan catat di `observations-and-bugs.md`.
