---
trigger: always_on
description: Mandatory session startup knowledge base reading and evidence-based observation/bug-fixing rules for MyBantu.
---

# Mandatory Session Rules — Knowledge Base & Evidence-Based Engineering

Setiap kali memulai sesi baru pada workspace **MyBantu**, agent **WAJIB** mengikuti aturan berikut tanpa pengecualian:

## 1. Wajib Membaca Knowledge Base di Awal Sesi
- Sebelum merencanakan perubahan, menulis kode, atau mendiagnosis bug, **baca terlebih dahulu** `knowledge-base/README.md` serta dokumen yang relevan dengan tugas:
  - `knowledge-base/tech-stack.md` (versi runtime, library, DB, Docker/Wazuh)
  - `knowledge-base/architecture-and-flows.md` (model, controller, guard auth, alur Midtrans, dan quirks codebase)
  - `knowledge-base/security-and-monitoring.md` (rate limiter, log channels, custom rules Wazuh)
  - `knowledge-base/observations-and-bugs.md` (temuan & riwayat bug fixing sebelumnya)

## 2. Dilarang Menebak Kode atau Alur Kerja (Evidence-First)
- **Jangan pernah berasumsi atau menebak** isi file, nama fungsi, struktur tabel, route, atau perilaku aplikasi.
- Selalu verifikasi langsung dengan membaca file sumber aktual (`read_file`) atau menjalankan pencarian/perintah diagnostik sebelum mengusulkan solusi atau melakukan edit.
- Setiap pernyataan observasi, analisis akar masalah (*root cause*), dan rencana perbaikan **wajib merujuk pada bukti eksplisit** (path file, nomor baris, potongan kode aktual, atau output error/test nyata).
- Jika suatu hal belum diverifikasi langsung dari kode atau runtime, nyatakan dengan jujur bahwa hal tersebut belum diperiksa lalu lakukan pemeriksaan terlebih dahulu.

## 3. Wajib Mendokumentasikan Observasi & Bug Fixing
- Setiap kali menyelesaikan perbaikan bug atau menemukan perilaku/batasan penting baru pada sistem, **tambahkan entri berbasis bukti eksplisit** ke `knowledge-base/observations-and-bugs.md` mengikuti template yang ada (Gejala, Bukti Eksplisit, Akar Masalah, Perbaikan, Verifikasi).
- Apabila terjadi perubahan pada tech stack, tabel database, route utama, atau konfigurasi monitoring/Wazuh, **perbarui dokumen terkait di `knowledge-base/`** agar tetap akurat untuk sesi berikutnya.
