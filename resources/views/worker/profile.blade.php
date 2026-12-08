@extends('layouts.app')

@section('title', 'Pengaturan Profil & Tarif — Panel Mitra ART MyBantu')

@section('content')
@php
    $isWorkerInactive = strtoupper($worker->status_worker ?? '') !== 'AKTIF';
    $admin = $adminContact ?? (\App\Models\Admin::where('status', 'AKTIF')->first() ?? \App\Models\Admin::first());
    $adminEmail = $admin?->email ?? 'admin@mybantu.id';
    $adminPhone = $admin?->phone_number ?? '081234567890';
    $cleanWa = preg_replace('/[^0-9]/', '', $adminPhone);
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
    $waMessage = "Halo Admin MyBantu, saya ingin mengajukan pengaktifan kembali status akun Mitra ART saya:\n- Nama: {$worker->fullname}\n- ID Mitra: #{$worker->id}\n- Email: {$worker->email}\nMohon bantuannya untuk mengaktifkan kembali akun saya. Terima kasih.";
    $mailSubject = "Pengajuan Pengaktifan Kembali Status Akun Mitra ART - {$worker->fullname} (#{$worker->id})";
    $mailBody = "Halo Admin MyBantu,%0D%0A%0D%0ASaya ingin mengajukan permohonan pengaktifan kembali status akun saya sebagai Mitra ART di platform MyBantu:%0D%0A- Nama Lengkap: {$worker->fullname}%0D%0A- ID Mitra: #{$worker->id}%0D%0A- Email Terdaftar: {$worker->email}%0D%0A- No. HP: {$worker->phone_number}%0D%0A%0D%0AMohon bantuannya untuk melakukan verifikasi dan mengaktifkan kembali status akun saya agar dapat menerima pesanan. Terima kasih.";

    $harianVal = isset($harianPrice) ? (int) $harianPrice->harga : 0;
    $mingguanVal = isset($mingguanPrice) ? (int) $mingguanPrice->harga : 0;
    $isHarianActive = $harianVal > 0;
    $isMingguanActive = $mingguanVal > 0;

    $lokasiRingkas = collect([$worker->kecamatan ?? null, $worker->kabupaten ?? null, $worker->provinsi ?? null])
        ->filter()
        ->implode(', ');

    $jabodetabekProfileForm = $jabodetabekForm ?? \App\Http\Controllers\WorkerController::jabodetabekFormHierarchy();
    $profileProvinsiLabels = [
        'DKI Jakarta' => 'DKI Jakarta (Jakarta Pusat, Barat, Timur, Selatan, Utara, Kep. Seribu)',
        'Jawa Barat'  => 'Jawa Barat (Bogor, Depok, Bekasi)',
        'Banten'      => 'Banten (Tangerang & Tangerang Selatan)',
    ];
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10 space-y-7">

    <!-- PAGE HEADER (BIRU LAUT TENANG, TANPA TOMBOL DUPLIKAT) -->
    <div class="ocean-banner rounded-3xl px-7 py-7 sm:px-9 sm:py-8 text-white shadow-card flex flex-col md:flex-row md:items-center justify-between gap-5">
        <div class="space-y-1.5">
            <p class="text-sm font-medium text-ocean-100">
                Panel Mitra Asisten Rumah Tangga
            </p>
            <h1 class="font-display text-2xl sm:text-3xl lg:text-[34px] font-bold text-white leading-tight">
                Pengaturan Profil &amp; Tarif Layanan
            </h1>
            <p class="text-[15px] text-ocean-100/95 max-w-2xl leading-relaxed">
                Perbarui foto, kelengkapan dokumen SKCK, deskripsi keahlian, tarif harian maupun mingguan, dan wilayah layanan Jabodetabek Anda.
            </p>
        </div>

        <div class="flex items-center gap-3 flex-shrink-0">
            @if(!$isWorkerInactive)
                <span class="inline-flex items-center gap-2 bg-white/15 border border-white/25 text-white text-sm font-semibold px-4 py-2 rounded-xl whitespace-nowrap">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-300"></span>
                    <span>Status Akun: Aktif</span>
                </span>
            @else
                <span class="inline-flex items-center gap-2 bg-rose-600/90 border border-rose-300/50 text-white text-sm font-semibold px-4 py-2 rounded-xl whitespace-nowrap">
                    <span class="w-2.5 h-2.5 rounded-full bg-white"></span>
                    <span>Status Akun: Nonaktif</span>
                </span>
            @endif
        </div>
    </div>

    @if($isWorkerInactive)
        <!-- BANNER AKUN NONAKTIF & OPSI HUBUNGI ADMIN -->
        <div class="bg-white border-2 border-rose-200 rounded-3xl p-6 sm:p-7 shadow-soft space-y-5">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="flex-1 space-y-1.5">
                    <h2 class="font-display text-lg sm:text-xl font-bold text-ocean-900">
                        Akun Mitra Anda Sedang Nonaktif
                    </h2>
                    <p class="text-sm sm:text-[15px] text-ink-muted leading-relaxed">
                        Profil Anda belum tampil pada daftar pencarian ART dan belum dapat menerima pesanan baru dari majikan. Hubungi tim Admin MyBantu untuk proses verifikasi dan pengaktifan kembali:
                    </p>
                </div>
            </div>

            <div class="pt-4 border-t border-rose-100 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <a href="https://wa.me/{{ $cleanWa }}?text={{ urlencode($waMessage) }}"
                   target="_blank"
                   class="flex-1 inline-flex items-center justify-center gap-2.5 bg-sage-600 hover:bg-sage-700 text-white text-sm font-semibold px-5 py-3 rounded-xl shadow-soft transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <span>WhatsApp Admin ({{ $adminPhone }})</span>
                </a>

                <a href="mailto:{{ $adminEmail }}?subject={{ rawurlencode($mailSubject) }}&body={{ $mailBody }}"
                   class="flex-1 inline-flex items-center justify-center gap-2.5 bg-ocean-600 hover:bg-ocean-700 text-white text-sm font-semibold px-5 py-3 rounded-xl shadow-soft transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span>Email Admin ({{ $adminEmail }})</span>
                </a>
            </div>
        </div>
    @endif

    <!-- ERROR ALERT -->
    @if (isset($errors) && $errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 p-5 rounded-2xl text-sm space-y-2 shadow-soft" role="alert">
            <div class="flex items-center gap-2.5 font-semibold">
                <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Mohon periksa kembali isian berikut:</span>
            </div>
            <ul class="list-disc pl-7 space-y-1 text-rose-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- WORKSPACE 2 KOLOM LEBAR -->
    <form id="workerProfileForm"
          onsubmit="return validateTarifForm(event)"
          action="{{ route('worker.profile.update') }}"
          method="POST"
          enctype="multipart/form-data"
          class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
        @csrf

        <!-- ============================================================== -->
        <!-- KOLOM KIRI (STICKY): RINGKASAN PROFIL & NAVIGASI LOMPAT CEPAT  -->
        <!-- ============================================================== -->
        <aside class="lg:col-span-4 lg:sticky lg:top-8 space-y-5">

            <!-- Kartu Ringkasan Mitra -->
            <div class="bg-white rounded-3xl border border-ocean-200/80 shadow-soft overflow-hidden">
                <div class="h-20 bg-gradient-to-r from-ocean-700 via-ocean-600 to-ocean-500"></div>

                <div class="px-6 pb-6 -mt-12 space-y-5">
                    <!-- Foto Profil Besar (Live Preview) -->
                    <div class="flex items-end justify-between gap-4">
                        <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl overflow-hidden bg-ocean-50 border-4 border-white shadow-card flex items-center justify-center flex-shrink-0">
                            @if(!empty($worker->foto_path))
                                <img id="previewWorkerFoto"
                                     src="{{ asset('storage/' . $worker->foto_path) }}"
                                     alt="{{ $worker->fullname }}"
                                     onerror="this.classList.add('hidden'); document.getElementById('previewWorkerFallback').classList.remove('hidden');"
                                     class="w-full h-full object-cover">
                                <div id="previewWorkerFallback" class="hidden w-full h-full flex items-center justify-center bg-ocean-600 text-white font-display font-bold text-3xl">
                                    {{ strtoupper(substr($worker->fullname, 0, 1)) }}
                                </div>
                            @else
                                <div id="previewWorkerFallback" class="w-full h-full flex items-center justify-center bg-ocean-600 text-white font-display font-bold text-3xl">
                                    {{ strtoupper(substr($worker->fullname, 0, 1)) }}
                                </div>
                                <img id="previewWorkerFoto" src="" alt="Preview Foto Profil" class="w-full h-full object-cover hidden">
                            @endif
                        </div>

                        <span class="mb-1 inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-ocean-50 text-ocean-700 border border-ocean-200 tabular-nums whitespace-nowrap">
                            ID #{{ str_pad($worker->id, 4, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    <!-- Identitas Singkat -->
                    <div class="space-y-1.5">
                        <h2 class="font-display text-2xl font-bold text-ocean-900 leading-snug">
                            {{ $worker->fullname }}
                        </h2>
                        <p class="flex items-start gap-2 text-sm text-ink-muted">
                            <svg class="w-4 h-4 text-ocean-600 mt-1 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ $lokasiRingkas ?: 'Wilayah Jabodetabek belum dipilih' }}</span>
                        </p>
                    </div>

                    <!-- Indikator Kelengkapan -->
                    <div class="flex flex-wrap gap-2">
                        @if(!$isWorkerInactive)
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-sage-800 bg-sage-50 border border-sage-200 px-3 py-1.5 rounded-xl whitespace-nowrap">
                                <svg class="w-3.5 h-3.5 text-sage-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span>Akun Aktif</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-700 bg-rose-50 border border-rose-200 px-3 py-1.5 rounded-xl whitespace-nowrap">
                                <span>Akun Nonaktif</span>
                            </span>
                        @endif

                        @if(!empty($worker->skck_path))
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-ocean-800 bg-ocean-50 border border-ocean-200 px-3 py-1.5 rounded-xl whitespace-nowrap">
                                <svg class="w-3.5 h-3.5 text-ocean-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <span>SKCK Terunggah</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200 px-3 py-1.5 rounded-xl whitespace-nowrap">
                                <span>SKCK Belum Ada</span>
                            </span>
                        @endif

                        @if($worker->hasVerifiedEmergencyContact())
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-sage-800 bg-sage-50 border border-sage-200 px-3 py-1.5 rounded-xl whitespace-nowrap">
                                <svg class="w-3.5 h-3.5 text-sage-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span>Kontak Darurat Terverifikasi</span>
                            </span>
                        @elseif($worker->hasEmergencyContact())
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200 px-3 py-1.5 rounded-xl whitespace-nowrap">
                                <span>Kontak Darurat Menunggu Cek Admin</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-700 bg-rose-50 border border-rose-200 px-3 py-1.5 rounded-xl whitespace-nowrap">
                                <span>Kontak Darurat Belum Diisi</span>
                            </span>
                        @endif
                    </div>

                    <!-- Ringkasan Tarif Aktif -->
                    <div class="bg-skycanvas/70 border border-ocean-100 rounded-2xl p-4 space-y-2.5 text-sm">
                        <p class="font-semibold text-ocean-900 text-xs">Tarif Aktif Saat Ini</p>
                        <div class="flex items-center justify-between">
                            <span class="text-ink-muted">Layanan Harian</span>
                            <span class="font-bold text-ocean-900 tabular-nums">
                                {{ $isHarianActive ? 'Rp ' . number_format($harianVal, 0, ',', '.') : 'Tidak aktif' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-ink-muted">Layanan Mingguan</span>
                            <span class="font-bold text-ocean-900 tabular-nums">
                                {{ $isMingguanActive ? 'Rp ' . number_format($mingguanVal, 0, ',', '.') : 'Tidak aktif' }}
                            </span>
                        </div>
                    </div>

                    <!-- Satu-Satunya Tombol Lihat Profil Publik (Tidak Dobel) -->
                    <a href="{{ route('product.detail', $worker->id) }}" target="_blank"
                       class="w-full inline-flex items-center justify-center gap-2 text-[15px] font-semibold text-ocean-700 bg-ocean-50 hover:bg-ocean-100 border border-ocean-200 px-4 py-3 rounded-xl transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        <span>Lihat Profil Publik</span>
                    </a>
                </div>
            </div>

            <!-- Navigasi Lompat Cepat Bagian Form (Desktop) -->
            <nav aria-label="Bagian Pengaturan Profil" class="hidden lg:block bg-white rounded-3xl border border-ocean-100 shadow-soft p-4">
                <p class="font-display text-sm font-bold text-ocean-900 px-3 pb-2.5 border-b border-ocean-100">
                    Bagian Pengaturan
                </p>
                <div class="mt-2 space-y-1 text-[15px]">
                    <a href="#bagian-identitas" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-ink-muted hover:text-ocean-800 hover:bg-ocean-50 font-medium transition-colors">
                        <svg class="w-4 h-4 text-ocean-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>Foto, Identitas &amp; SKCK</span>
                    </a>
                    <a href="#bagian-keahlian" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-ink-muted hover:text-ocean-800 hover:bg-ocean-50 font-medium transition-colors">
                        <svg class="w-4 h-4 text-ocean-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Deskripsi &amp; Keahlian</span>
                    </a>
                    <a href="#bagian-tarif" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-ink-muted hover:text-ocean-800 hover:bg-ocean-50 font-medium transition-colors">
                        <svg class="w-4 h-4 text-ocean-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Tarif Harian &amp; Mingguan</span>
                    </a>
                    <a href="#bagian-domisili" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-ink-muted hover:text-ocean-800 hover:bg-ocean-50 font-medium transition-colors">
                        <svg class="w-4 h-4 text-ocean-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Kontak &amp; Domisili</span>
                    </a>
                    <a href="#bagian-keamanan" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-ink-muted hover:text-ocean-800 hover:bg-ocean-50 font-medium transition-colors">
                        <svg class="w-4 h-4 text-ocean-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>Kata Sandi Akun</span>
                    </a>
                </div>
            </nav>

        </aside>

        <!-- ============================================================== -->
        <!-- KOLOM KANAN: FORM PENGATURAN LAPANG & RAMAH DIBACA             -->
        <!-- ============================================================== -->
        <div class="lg:col-span-8 space-y-6">

            <!-- BAGIAN 1: FOTO PROFIL, IDENTITAS & SKCK -->
            <section id="bagian-identitas" class="scroll-mt-20 lg:scroll-mt-8 bg-white rounded-3xl border border-ocean-200/80 shadow-soft p-6 sm:p-8 space-y-6">
                <div class="border-b border-ocean-100 pb-4">
                    <h2 class="font-display text-xl sm:text-2xl font-bold text-ocean-900">
                        Foto Profil, Data Diri &amp; Dokumen SKCK
                    </h2>
                    <p class="text-sm text-ink-muted mt-1">
                        Data identitas KTP dikunci demi keamanan, sedangkan foto profil dan berkas SKCK dapat Anda perbarui kapan saja.
                    </p>
                </div>

                <!-- Upload Foto Profil -->
                <div class="space-y-2">
                    <label for="fotoInput" class="block text-[15px] font-semibold text-ocean-900">
                        Ganti Foto Profil
                    </label>
                    <input type="file"
                           name="foto"
                           id="fotoInput"
                           accept="image/png,image/jpeg,image/jpg"
                           onchange="previewWorkerImage(event)"
                           class="w-full text-sm text-ink-muted file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-ocean-100 file:text-ocean-800 hover:file:bg-ocean-200 border border-ocean-200 rounded-2xl p-1.5 bg-skycanvas/40 cursor-pointer transition-colors">
                    <p class="text-xs text-ink-subtle">
                        Gunakan foto wajah yang sopan, terang, dan jelas agar keluarga majikan lebih nyaman memilih profil Anda (JPG atau PNG, maksimal 2MB).
                    </p>
                </div>

                <!-- Identitas Terverifikasi (Read-Only) -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-1">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-ocean-900">
                            ID Mitra
                        </label>
                        <input type="text"
                               value="ID #{{ str_pad($worker->id, 4, '0', STR_PAD_LEFT) }}"
                               disabled
                               readonly
                               class="w-full bg-skycanvas/60 border border-ocean-100 rounded-xl px-4 py-3 text-[15px] font-bold text-ocean-800 tabular-nums cursor-not-allowed">
                        <p class="text-xs text-ink-subtle">ID resmi terdaftar di MyBantu.</p>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-ocean-900">
                            Nama Lengkap (KTP)
                        </label>
                        <input type="text"
                               value="{{ $worker->fullname }}"
                               disabled
                               readonly
                               class="w-full bg-skycanvas/60 border border-ocean-100 rounded-xl px-4 py-3 text-[15px] font-semibold text-ocean-800 cursor-not-allowed">
                        <p class="text-xs text-ink-subtle">Sesuai data identitas terverifikasi.</p>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-ocean-900">
                            NIK KTP
                        </label>
                        <input type="text"
                               value="{{ $worker->nik }}"
                               disabled
                               readonly
                               class="w-full bg-skycanvas/60 border border-ocean-100 rounded-xl px-4 py-3 text-[15px] font-semibold text-ocean-800 tabular-nums cursor-not-allowed">
                        <p class="text-xs text-ink-subtle">16 digit nomor kependudukan.</p>
                    </div>
                </div>

                <!-- Upload Dokumen SKCK -->
                <div class="bg-ocean-50/60 border border-ocean-200/80 rounded-2xl p-5 space-y-3.5">
                    <div class="flex flex-wrap items-center justify-between gap-2.5">
                        <label for="skckInput" class="text-[15px] font-bold text-ocean-900">
                            Dokumen SKCK Kepolisian
                        </label>
                        @if(!empty($worker->skck_path))
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-sage-800 bg-sage-50 border border-sage-200 px-3 py-1 rounded-full whitespace-nowrap">
                                <svg class="w-3.5 h-3.5 text-sage-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span>Berkas SKCK Terunggah</span>
                            </span>
                        @else
                            <span class="inline-flex items-center text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200 px-3 py-1 rounded-full whitespace-nowrap">
                                Belum Ada Dokumen SKCK
                            </span>
                        @endif
                    </div>

                    <p class="text-sm text-ink-muted leading-relaxed">
                        Unggah foto atau scan SKCK aktif dari Kepolisian sebagai bukti rekam jejak baik. Berkas SKCK meningkatkan kepercayaan keluarga majikan terhadap profil Anda (Format PDF, JPG, atau PNG, maks 2MB).
                    </p>

                    <input type="file"
                           name="skck"
                           id="skckInput"
                           accept=".jpg,.jpeg,.png,.pdf"
                           class="w-full text-sm text-ink-muted file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-ocean-100 file:text-ocean-800 hover:file:bg-ocean-200 border border-ocean-200 rounded-2xl p-1.5 bg-white cursor-pointer transition-colors">

                    @if(!empty($worker->skck_path))
                        <div class="pt-1">
                            <a href="{{ asset('storage/' . $worker->skck_path) }}" target="_blank"
                               class="inline-flex items-center gap-2 text-sm font-semibold text-ocean-700 hover:text-ocean-900 bg-white px-4 py-2 rounded-xl border border-ocean-200 shadow-2xs transition-colors">
                                <svg class="w-4 h-4 text-ocean-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span>Lihat Dokumen SKCK Saat Ini</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            </section>

            <!-- BAGIAN 2: DESKRIPSI DIRI & KEAHLIAN -->
            <section id="bagian-keahlian" class="scroll-mt-20 lg:scroll-mt-8 bg-white rounded-3xl border border-ocean-200/80 shadow-soft p-6 sm:p-8 space-y-5">
                <div class="border-b border-ocean-100 pb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-display text-xl sm:text-2xl font-bold text-ocean-900">
                            Deskripsi Diri &amp; Keahlian ART
                        </h2>
                        <p class="text-sm text-ink-muted mt-1">
                            Ditampilkan langsung pada halaman profil publik agar majikan mengenal pengalaman Anda.
                        </p>
                    </div>
                    <span class="text-xs font-semibold bg-ocean-50 text-ocean-700 border border-ocean-200 px-3 py-1 rounded-full whitespace-nowrap">
                        Tampil di Publik
                    </span>
                </div>

                <div class="space-y-2">
                    <label for="description" class="block text-[15px] font-semibold text-ocean-900">
                        Ceritakan Pengalaman, Keahlian, dan Kebiasaan Kerja Anda
                    </label>
                    <textarea name="description"
                              id="description"
                              rows="4"
                              class="w-full bg-skycanvas/35 border border-ocean-200 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 leading-relaxed focus:bg-white focus:outline-none focus:ring-4 focus:ring-ocean-500/15 focus:border-ocean-500 transition"
                              placeholder="Contoh: Saya berpengalaman 4 tahun sebagai asisten rumah tangga. Terbiasa menyapu, mengepel, mencuci dan menyetrika, memasak masakan rumahan, serta menjaga kebersihan rumah dengan teliti dan ramah.">{{ old('description', $worker->description) }}</textarea>
                    <p class="text-xs text-ink-subtle">
                        Keluarga majikan lebih cepat memilih mitra yang menjelaskan keahliannya secara jelas dan sopan.
                    </p>
                </div>
            </section>

            <!-- BAGIAN 3: PENGATURAN TARIF LAYANAN -->
            <section id="bagian-tarif" class="scroll-mt-20 lg:scroll-mt-8 bg-white rounded-3xl border border-ocean-200/80 shadow-soft p-6 sm:p-8 space-y-6">
                <div class="border-b border-ocean-100 pb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-display text-xl sm:text-2xl font-bold text-ocean-900">
                            Pengaturan Tarif Layanan
                        </h2>
                        <p class="text-sm text-ink-muted mt-1">
                            Aktifkan layanan Harian, Mingguan, atau keduanya sekaligus sesuai ketersediaan Anda.
                        </p>
                    </div>
                    <span class="text-xs font-semibold bg-ocean-50 text-ocean-700 border border-ocean-200 px-3 py-1 rounded-full whitespace-nowrap">
                        Bisa Pilih Keduanya
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Opsi 1: Harian -->
                    <div id="cardHarian" class="border-2 rounded-2xl p-5 space-y-4 transition-colors {{ $isHarianActive ? 'border-ocean-400 bg-ocean-50/45' : 'border-ocean-100 bg-skycanvas/35' }}">
                        <div class="flex items-center justify-between gap-2">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox"
                                       name="tipe_pekerjaan[]"
                                       value="Harian"
                                       id="checkHarian"
                                       onchange="toggleRateInput('Harian')"
                                       {{ $isHarianActive ? 'checked' : '' }}
                                       class="w-5 h-5 rounded-md accent-ocean-600 border-ocean-300 cursor-pointer">
                                <span class="font-display font-bold text-lg text-ocean-900">Layanan Harian</span>
                            </label>
                            <span class="text-xs font-semibold text-ocean-800 bg-ocean-100 px-2.5 py-1 rounded-lg whitespace-nowrap">Per Hari</span>
                        </div>
                        <p class="text-sm text-ink-muted leading-relaxed">
                            Dihitung per 1 hari kerja, cocok untuk kebutuhan bantuan rumah tangga singkat atau panggilan.
                        </p>
                        <div class="space-y-1.5">
                            <label for="harga_harian" class="block text-sm font-semibold text-ocean-900">
                                Tarif Jasa Harian <span id="reqHarianBadge" class="text-rose-600 {{ $isHarianActive ? '' : 'hidden' }}">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-sm font-bold text-ink-subtle">Rp</span>
                                <input type="number"
                                       name="harga_harian"
                                       id="harga_harian"
                                       value="{{ old('harga_harian', $harianVal) }}"
                                       min="0"
                                       step="1000"
                                       {{ $isHarianActive ? 'required' : '' }}
                                       class="w-full bg-white border border-ocean-200 rounded-xl pl-12 pr-4 py-3 text-base font-bold text-ocean-900 tabular-nums focus:outline-none focus:ring-4 focus:ring-ocean-500/15 focus:border-ocean-500 transition"
                                       placeholder="0">
                            </div>
                            <span class="text-xs text-ink-subtle block">Wajib diisi lebih dari Rp 0 jika layanan Harian aktif.</span>
                        </div>
                    </div>

                    <!-- Opsi 2: Mingguan -->
                    <div id="cardMingguan" class="border-2 rounded-2xl p-5 space-y-4 transition-colors {{ $isMingguanActive ? 'border-ocean-400 bg-ocean-50/45' : 'border-ocean-100 bg-skycanvas/35' }}">
                        <div class="flex items-center justify-between gap-2">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox"
                                       name="tipe_pekerjaan[]"
                                       value="Mingguan"
                                       id="checkMingguan"
                                       onchange="toggleRateInput('Mingguan')"
                                       {{ $isMingguanActive ? 'checked' : '' }}
                                       class="w-5 h-5 rounded-md accent-ocean-600 border-ocean-300 cursor-pointer">
                                <span class="font-display font-bold text-lg text-ocean-900">Layanan Mingguan</span>
                            </label>
                            <span class="text-xs font-semibold text-ocean-800 bg-ocean-100 px-2.5 py-1 rounded-lg whitespace-nowrap">Per 7 Hari</span>
                        </div>
                        <p class="text-sm text-ink-muted leading-relaxed">
                            Dihitung per periode 1 minggu (7 hari kerja berkelanjutan) untuk kebutuhan rutin keluarga.
                        </p>
                        <div class="space-y-1.5">
                            <label for="harga_mingguan" class="block text-sm font-semibold text-ocean-900">
                                Tarif Jasa Mingguan <span id="reqMingguanBadge" class="text-rose-600 {{ $isMingguanActive ? '' : 'hidden' }}">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-sm font-bold text-ink-subtle">Rp</span>
                                <input type="number"
                                       name="harga_mingguan"
                                       id="harga_mingguan"
                                       value="{{ old('harga_mingguan', $mingguanVal) }}"
                                       min="0"
                                       step="1000"
                                       {{ $isMingguanActive ? 'required' : '' }}
                                       class="w-full bg-white border border-ocean-200 rounded-xl pl-12 pr-4 py-3 text-base font-bold text-ocean-900 tabular-nums focus:outline-none focus:ring-4 focus:ring-ocean-500/15 focus:border-ocean-500 transition"
                                       placeholder="0">
                            </div>
                            <span class="text-xs text-ink-subtle block">Wajib diisi lebih dari Rp 0 jika layanan Mingguan aktif.</span>
                        </div>
                    </div>
                </div>

                <p class="text-sm text-ink-muted bg-skycanvas/60 border border-ocean-100 rounded-2xl px-4 py-3">
                    Minimal salah satu opsi layanan (Harian atau Mingguan) harus dicentang aktif agar perubahan dapat disimpan.
                </p>
            </section>

            <!-- BAGIAN 4: KONTAK & WILAYAH DOMISILI JABODETABEK -->
            <section id="bagian-domisili" class="scroll-mt-20 lg:scroll-mt-8 bg-white rounded-3xl border border-ocean-200/80 shadow-soft p-6 sm:p-8 space-y-6">
                <div class="border-b border-ocean-100 pb-4">
                    <h2 class="font-display text-xl sm:text-2xl font-bold text-ocean-900">
                        Kontak &amp; Wilayah Domisili Jabodetabek
                    </h2>
                    <p class="text-sm text-ink-muted mt-1">
                        Pastikan provinsi, kota/kabupaten, dan kecamatan sesuai agar profil Anda muncul tepat di pencarian majikan sekitar.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="space-y-1.5">
                        <label for="email" class="block text-[15px] font-semibold text-ocean-900">
                            Alamat Email <span class="text-rose-600">*</span>
                        </label>
                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email', $worker->email) }}"
                               class="w-full bg-skycanvas/35 border border-ocean-200 rounded-xl px-4 py-3 text-[15px] font-medium text-ocean-900 focus:bg-white focus:outline-none focus:ring-4 focus:ring-ocean-500/15 focus:border-ocean-500 transition"
                               required>
                    </div>

                    <div class="space-y-1.5">
                        <label for="phone_number" class="block text-[15px] font-semibold text-ocean-900">
                            Nomor Handphone / WhatsApp <span class="text-rose-600">*</span>
                        </label>
                        <input type="text"
                               name="phone_number"
                               id="phone_number"
                               value="{{ old('phone_number', $worker->phone_number) }}"
                               class="w-full bg-skycanvas/35 border border-ocean-200 rounded-xl px-4 py-3 text-[15px] font-medium text-ocean-900 tabular-nums focus:bg-white focus:outline-none focus:ring-4 focus:ring-ocean-500/15 focus:border-ocean-500 transition"
                               required>
                    </div>
                </div>

                <!-- Kontak Darurat Keluarga / Penjamin -->
                <div class="bg-skycanvas/50 border border-ocean-200 rounded-2xl p-5 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="font-display text-base font-bold text-ocean-900">
                                Kontak Darurat Keluarga / Penjamin <span class="text-rose-600">*</span>
                            </h3>
                            <p class="text-xs text-ink-muted mt-0.5">
                                Harus berbeda dari nomor utama Anda. Setiap perubahan data kontak darurat akan me-reset status verifikasi untuk dicek ulang oleh Admin.
                            </p>
                        </div>
                        @if($worker->hasVerifiedEmergencyContact())
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-sage-800 bg-sage-50 border border-sage-200 px-3 py-1 rounded-full">
                                ✓ Terverifikasi Admin
                            </span>
                        @elseif($worker->hasEmergencyContact())
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200 px-3 py-1 rounded-full">
                                ⏳ Menunggu Verifikasi Admin
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-700 bg-rose-50 border border-rose-200 px-3 py-1 rounded-full">
                                Belum Diisi
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="space-y-1.5">
                            <label for="emergency_contact_name" class="block text-sm font-semibold text-ocean-900">
                                Nama Kontak Darurat <span class="text-rose-600">*</span>
                            </label>
                            <input type="text"
                                   name="emergency_contact_name"
                                   id="emergency_contact_name"
                                   value="{{ old('emergency_contact_name', $worker->emergency_contact_name) }}"
                                   placeholder="Nama keluarga/penjamin"
                                   class="w-full bg-white border border-ocean-200 rounded-xl px-4 py-3 text-[15px] font-medium text-ocean-900 focus:outline-none focus:ring-4 focus:ring-ocean-500/15 focus:border-ocean-500 transition"
                                   required>
                        </div>

                        <div class="space-y-1.5">
                            <label for="emergency_contact_relation" class="block text-sm font-semibold text-ocean-900">
                                Hubungan <span class="text-rose-600">*</span>
                            </label>
                            <select name="emergency_contact_relation"
                                    id="emergency_contact_relation"
                                    class="w-full bg-white border border-ocean-200 rounded-xl px-4 py-3 text-[15px] font-medium text-ocean-900 focus:outline-none focus:ring-4 focus:ring-ocean-500/15 focus:border-ocean-500 transition"
                                    required>
                                <option value="">-- Pilih Hubungan --</option>
                                @foreach(\App\Models\Worker::EMERGENCY_CONTACT_RELATIONS as $relation)
                                    <option value="{{ $relation }}" {{ old('emergency_contact_relation', $worker->emergency_contact_relation) === $relation ? 'selected' : '' }}>
                                        {{ $relation }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label for="emergency_contact_phone" class="block text-sm font-semibold text-ocean-900">
                                Nomor HP / WA Darurat <span class="text-rose-600">*</span>
                            </label>
                            <input type="tel"
                                   name="emergency_contact_phone"
                                   id="emergency_contact_phone"
                                   value="{{ old('emergency_contact_phone', $worker->emergency_contact_phone) }}"
                                   placeholder="0813xxxxxxxx"
                                   class="w-full bg-white border border-ocean-200 rounded-xl px-4 py-3 text-[15px] font-medium text-ocean-900 tabular-nums focus:outline-none focus:ring-4 focus:ring-ocean-500/15 focus:border-ocean-500 transition"
                                   required>
                        </div>
                    </div>
                </div>

                <!-- Chained Select 3-Level Jabodetabek -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="space-y-1.5">
                        <label for="selectProvinsi" class="block text-[15px] font-semibold text-ocean-900">
                            Provinsi Penugasan <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <select name="provinsi"
                                    id="selectProvinsi"
                                    onchange="onProfileProvinsiChange(this.value)"
                                    class="w-full appearance-none bg-skycanvas/35 border border-ocean-200 rounded-xl px-4 pr-10 py-3 text-[15px] font-medium text-ocean-900 focus:bg-white focus:outline-none focus:ring-4 focus:ring-ocean-500/15 focus:border-ocean-500 transition"
                                    required>
                                <option value="">-- Pilih Provinsi Jabodetabek --</option>
                                @foreach(array_keys($jabodetabekProfileForm) as $provName)
                                    <option value="{{ $provName }}" {{ old('provinsi', $worker->provinsi) == $provName ? 'selected' : '' }}>
                                        {{ $profileProvinsiLabels[$provName] ?? $provName }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3.5 text-ocean-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="selectKabupaten" class="block text-[15px] font-semibold text-ocean-900">
                            Kota / Kabupaten Penugasan <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <select name="kabupaten"
                                    id="selectKabupaten"
                                    onchange="onProfileKabupatenChange(document.getElementById('selectProvinsi').value, this.value)"
                                    class="w-full appearance-none bg-skycanvas/35 border border-ocean-200 rounded-xl px-4 pr-10 py-3 text-[15px] font-medium text-ocean-900 focus:bg-white focus:outline-none focus:ring-4 focus:ring-ocean-500/15 focus:border-ocean-500 transition"
                                    required>
                                <option value="">-- Pilih Provinsi Dahulu --</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3.5 text-ocean-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="selectKecamatan" class="block text-[15px] font-semibold text-ocean-900">
                        Kecamatan Domisili
                    </label>
                    <div class="relative">
                        <select name="kecamatan"
                                id="selectKecamatan"
                                class="w-full appearance-none bg-skycanvas/35 border border-ocean-200 rounded-xl px-4 pr-10 py-3 text-[15px] font-medium text-ocean-900 focus:bg-white focus:outline-none focus:ring-4 focus:ring-ocean-500/15 focus:border-ocean-500 transition">
                            <option value="">-- Pilih Kota / Kabupaten Dahulu --</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3.5 text-ocean-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-ink-subtle">
                        Membantu profil Anda muncul paling relevan saat majikan menyaring pencarian berdasarkan kecamatan.
                    </p>
                </div>

                <div class="space-y-1.5">
                    <label for="alamat_lengkap" class="block text-[15px] font-semibold text-ocean-900">
                        Alamat Lengkap Tempat Tinggal <span class="text-rose-600">*</span>
                    </label>
                    <textarea name="alamat_lengkap"
                              id="alamat_lengkap"
                              rows="3"
                              class="w-full bg-skycanvas/35 border border-ocean-200 rounded-2xl px-4 py-3.5 text-[15px] font-medium text-ocean-900 leading-relaxed focus:bg-white focus:outline-none focus:ring-4 focus:ring-ocean-500/15 focus:border-ocean-500 transition"
                              required>{{ old('alamat_lengkap', $worker->alamat_lengkap) }}</textarea>
                </div>
            </section>

            <!-- BAGIAN 5: UBAH KATA SANDI (OPSIONAL) -->
            <section id="bagian-keamanan" class="scroll-mt-20 lg:scroll-mt-8 bg-white rounded-3xl border border-ocean-200/80 shadow-soft p-6 sm:p-8 space-y-6">
                <div class="border-b border-ocean-100 pb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-display text-xl sm:text-2xl font-bold text-ocean-900">
                            Ubah Kata Sandi Akun
                        </h2>
                        <p class="text-sm text-ink-muted mt-1">
                            Kosongkan kolom ini apabila Anda tidak ingin mengganti kata sandi saat ini.
                        </p>
                    </div>
                    <span class="text-xs font-semibold bg-skycanvas text-ink-muted border border-ocean-200 px-3 py-1 rounded-full whitespace-nowrap">
                        Opsional
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="space-y-1.5">
                        <label for="password" class="block text-[15px] font-semibold text-ocean-900">
                            Kata Sandi Baru
                        </label>
                        <input type="password"
                               name="password"
                               id="password"
                               placeholder="Minimal 6 karakter"
                               class="w-full bg-skycanvas/35 border border-ocean-200 rounded-xl px-4 py-3 text-[15px] text-ocean-900 focus:bg-white focus:outline-none focus:ring-4 focus:ring-ocean-500/15 focus:border-ocean-500 transition">
                    </div>

                    <div class="space-y-1.5">
                        <label for="password_confirmation" class="block text-[15px] font-semibold text-ocean-900">
                            Konfirmasi Kata Sandi Baru
                        </label>
                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               placeholder="Ulangi kata sandi baru"
                               class="w-full bg-skycanvas/35 border border-ocean-200 rounded-xl px-4 py-3 text-[15px] text-ocean-900 focus:bg-white focus:outline-none focus:ring-4 focus:ring-ocean-500/15 focus:border-ocean-500 transition">
                    </div>
                </div>
            </section>

            <!-- PANEL SIMPAN PERUBAHAN -->
            <div class="bg-white rounded-3xl border border-ocean-200/80 shadow-soft p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <p class="text-sm text-ink-muted">
                    Perubahan foto, tarif, dan domisili akan langsung diperbarui pada profil publik Anda.
                </p>
                <div class="flex items-center justify-end gap-3 flex-shrink-0">
                    <a href="{{ route('worker.transaksi') }}"
                       class="px-5 py-3 rounded-xl border border-ocean-200 text-ocean-800 font-semibold text-[15px] hover:bg-ocean-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 bg-ocean-600 hover:bg-ocean-700 text-white font-semibold px-6 py-3 rounded-xl text-[15px] shadow-soft transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </div>

        </div>
    </form>

</div>

<script>
    function previewWorkerImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('previewWorkerFoto');
                const fallback = document.getElementById('previewWorkerFallback');
                if (img) {
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                }
                if (fallback) {
                    fallback.classList.add('hidden');
                }
            };
            reader.readAsDataURL(file);
        }
    }

    function toggleRateInput(tipe) {
        if (tipe === 'Harian') {
            const check = document.getElementById('checkHarian');
            const input = document.getElementById('harga_harian');
            const card = document.getElementById('cardHarian');
            const badge = document.getElementById('reqHarianBadge');
            if (check.checked) {
                card.className = "border-2 rounded-2xl p-5 space-y-4 transition-colors border-ocean-400 bg-ocean-50/45";
                input.required = true;
                if (badge) badge.classList.remove('hidden');
                if (!input.value) {
                    input.value = 0;
                }
                input.focus();
            } else {
                card.className = "border-2 rounded-2xl p-5 space-y-4 transition-colors border-ocean-100 bg-skycanvas/35";
                input.required = false;
                if (badge) badge.classList.add('hidden');
                input.value = 0;
            }
        } else if (tipe === 'Mingguan') {
            const check = document.getElementById('checkMingguan');
            const input = document.getElementById('harga_mingguan');
            const card = document.getElementById('cardMingguan');
            const badge = document.getElementById('reqMingguanBadge');
            if (check.checked) {
                card.className = "border-2 rounded-2xl p-5 space-y-4 transition-colors border-ocean-400 bg-ocean-50/45";
                input.required = true;
                if (badge) badge.classList.remove('hidden');
                if (!input.value) {
                    input.value = 0;
                }
                input.focus();
            } else {
                card.className = "border-2 rounded-2xl p-5 space-y-4 transition-colors border-ocean-100 bg-skycanvas/35";
                input.required = false;
                if (badge) badge.classList.add('hidden');
                input.value = 0;
            }
        }
    }

    function validateTarifForm(e) {
        const checkHarian = document.getElementById('checkHarian').checked;
        const checkMingguan = document.getElementById('checkMingguan').checked;
        const hargaHarian = parseFloat(document.getElementById('harga_harian').value) || 0;
        const hargaMingguan = parseFloat(document.getElementById('harga_mingguan').value) || 0;

        if (!checkHarian && !checkMingguan) {
            e.preventDefault();
            alert('Minimal salah satu opsi layanan (Harian atau Mingguan) harus dicentang untuk menyimpan perubahan!');
            return false;
        }

        if (checkHarian && hargaHarian <= 0) {
            e.preventDefault();
            alert('Layanan Harian aktif! Tarif Harian wajib diisi dengan nominal lebih dari Rp 0.');
            document.getElementById('harga_harian').focus();
            return false;
        }

        if (checkMingguan && hargaMingguan <= 0) {
            e.preventDefault();
            alert('Layanan Mingguan aktif! Tarif Mingguan wajib diisi dengan nominal lebih dari Rp 0.');
            document.getElementById('harga_mingguan').focus();
            return false;
        }

        return true;
    }

    const profileJabodetabekHierarchy = @json($jabodetabekProfileForm);
    const legacyKabAliases = {
        'bogor': 'Kabupaten Bogor',
        'bekasi': 'Kabupaten Bekasi',
        'tangerang': 'Kabupaten Tangerang',
        'depok': 'Kota Depok'
    };

    function normalizeKabupatenName(rawKab) {
        if (!rawKab) return '';
        const key = rawKab.trim().toLowerCase();
        return legacyKabAliases[key] || rawKab.trim();
    }

    function onProfileProvinsiChange(provinsiName, selectedKabupaten = '', selectedKecamatan = '') {
        const kabSelect = document.getElementById('selectKabupaten');
        const kecSelect = document.getElementById('selectKecamatan');
        if (!kabSelect || !kecSelect) return;

        kabSelect.innerHTML = '';
        kecSelect.innerHTML = '<option value="">-- Pilih Kota / Kabupaten Dahulu --</option>';

        if (!provinsiName || !profileJabodetabekHierarchy[provinsiName]) {
            kabSelect.innerHTML = '<option value="">-- Pilih Provinsi Dahulu --</option>';
            return;
        }

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = '-- Pilih Kota / Kabupaten --';
        kabSelect.appendChild(placeholder);

        const normKab = normalizeKabupatenName(selectedKabupaten);
        Object.keys(profileJabodetabekHierarchy[provinsiName]).forEach(function (kabName) {
            const opt = document.createElement('option');
            opt.value = kabName;
            opt.textContent = kabName;
            if (normKab && normKab.toLowerCase() === kabName.toLowerCase()) {
                opt.selected = true;
            }
            kabSelect.appendChild(opt);
        });

        if (normKab) {
            onProfileKabupatenChange(provinsiName, normKab, selectedKecamatan);
        }
    }

    function onProfileKabupatenChange(provinsiName, kabupatenName, selectedKecamatan = '') {
        const kecSelect = document.getElementById('selectKecamatan');
        if (!kecSelect) return;

        kecSelect.innerHTML = '';

        if (!provinsiName || !kabupatenName || !profileJabodetabekHierarchy[provinsiName] || !profileJabodetabekHierarchy[provinsiName][kabupatenName]) {
            kecSelect.innerHTML = '<option value="">-- Pilih Kota / Kabupaten Dahulu --</option>';
            return;
        }

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = '-- Pilih Kecamatan --';
        kecSelect.appendChild(placeholder);

        profileJabodetabekHierarchy[provinsiName][kabupatenName].forEach(function (kecName) {
            const opt = document.createElement('option');
            opt.value = kecName;
            opt.textContent = kecName;
            if (selectedKecamatan && selectedKecamatan.toLowerCase() === kecName.toLowerCase()) {
                opt.selected = true;
            }
            kecSelect.appendChild(opt);
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const initialProv = document.getElementById('selectProvinsi').value;
        const currentKab = @json(old('kabupaten', $worker->kabupaten ?? ''));
        const currentKec = @json(old('kecamatan', $worker->kecamatan ?? ''));
        if (initialProv) {
            onProfileProvinsiChange(initialProv, currentKab, currentKec);
        }
    });
</script>
@endsection
