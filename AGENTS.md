<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

<mybantu-knowledge-base-rules>
# Aturan Wajib Sesi Baru — Knowledge Base & Evidence-Based Engineering

1. **Baca Knowledge Base Sebelum Bertindak:** Pada setiap sesi baru, sebelum menulis kode, melakukan refactoring, atau memperbaiki bug, WAJIB baca `knowledge-base/README.md` dan dokumen relevan di folder `knowledge-base/` (`tech-stack.md`, `architecture-and-flows.md`, `security-and-monitoring.md`, `observations-and-bugs.md`).
2. **Dilarang Menebak Kode & Alur Kerja:** Setiap observasi, analisis akar masalah, dan bug fixing HARUS didasarkan pada **bukti eksplisit** dari file kode sumber (`path:baris`), konfigurasi aktual, atau output error/test nyata. Jangan pernah mengarang atau berasumsi tentang route, kolom database, method, atau alur kerja tanpa membacanya langsung.
3. **Verifikasi & Catat Bukti:** Setiap perubahan kode wajib diverifikasi dengan test/check nyata, dan setiap temuan observasi atau perbaikan bug baru wajib dicatat di `knowledge-base/observations-and-bugs.md` (serta memperbarui file `knowledge-base/` lain bila arsitektur/stack berubah).
</mybantu-knowledge-base-rules>
