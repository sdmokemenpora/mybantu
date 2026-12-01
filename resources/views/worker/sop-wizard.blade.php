@extends('layouts.app')

@section('title', 'Panduan SOP Kerja #' . $session->id_transaksi . ' — MyBantu')

@section('content')
@php
    $beforeEvidences = $session->evidences->where('phase', 'before');
    $afterEvidences = $session->evidences->where('phase', 'after');
    $valuablesEvidences = $session->evidences->where('phase', 'valuables');
    $checklistItems = $session->checklistItems;
    $completionPct = $session->checklistCompletionPercent();
    $areaLabels = \App\Services\SopWorkflowService::allAreaLabels();
    $isLocked = in_array($session->status, ['awaiting_confirmation', 'approved', 'auto_approved'], true);
@endphp

<div class="max-w-3xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">

    <!-- HEADER RINGKAS MOBILE-FIRST -->
    <div class="ocean-banner rounded-3xl p-6 text-white shadow-card space-y-4">
        <div class="flex items-center justify-between gap-3">
            <a href="{{ route('worker.transaksi') }}"
               class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold bg-white/15 hover:bg-white/25 border border-white/25 px-3.5 py-2 rounded-full transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali</span>
            </a>
            <span class="font-mono text-xs sm:text-sm font-bold bg-white/15 border border-white/25 px-3 py-1 rounded-full">
                #{{ $session->id_transaksi }}
            </span>
        </div>

        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold leading-tight">
                Panduan SOP Kerja ART
            </h1>
            <p class="text-sm text-ocean-100 mt-1">
                Majikan: <strong>{{ $firstTrx->user->name ?? 'Majikan' }}</strong> ·
                Tanggal: <strong>{{ $session->work_date->format('d M Y') }}</strong>
            </p>
        </div>

        @if($allSessions->count() > 1)
            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                @foreach($allSessions as $s)
                    <a href="{{ route('worker.sop.wizard', ['idTransaksi' => $session->id_transaksi, 'date' => $s->work_date->format('Y-m-d')]) }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-semibold flex-shrink-0 border transition-colors {{ $s->id === $session->id ? 'bg-white text-ocean-800 border-white' : 'bg-white/15 text-white border-white/25 hover:bg-white/25' }}">
                        Hari {{ $loop->iteration }} ({{ $s->work_date->format('d/m') }})
                    </a>
                @endforeach
            </div>
        @endif

        <!-- STEPPER 4 LANGKAH BESAR -->
        <div class="grid grid-cols-4 gap-2 pt-2">
            @php
                $steps = [
                    1 => ['label' => 'Check-in', 'done' => (bool) $session->checked_in_at],
                    2 => ['label' => 'Foto Awal', 'done' => $hasBefore],
                    3 => ['label' => 'Checklist', 'done' => $allChecklistDone],
                    4 => ['label' => 'Selesai', 'done' => $isLocked],
                ];
            @endphp
            @foreach($steps as $num => $st)
                <a href="{{ route('worker.sop.wizard', ['idTransaksi' => $session->id_transaksi, 'date' => $session->work_date->format('Y-m-d'), 'step' => $num]) }}"
                   class="rounded-2xl p-2.5 text-center border transition-colors {{ $activeStep === $num ? 'bg-white text-ocean-900 border-white shadow-soft' : ($st['done'] ? 'bg-sage-600/90 text-white border-sage-400' : 'bg-white/10 text-ocean-100 border-white/20') }}">
                    <span class="block text-base font-bold tabular-nums">{{ $st['done'] ? '✓' : $num }}</span>
                    <span class="block text-[11px] font-semibold leading-tight mt-0.5">{{ $st['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- BANNER STATUS OFFLINE QUEUE -->
    <div id="offlineQueueBanner" class="hidden bg-amber-50 border-2 border-amber-300 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="text-sm text-amber-900">
            <strong class="block">Mode Offline Aktif</strong>
            <span id="offlineQueueText">Data tersimpan aman di HP Anda dan akan terkirim otomatis saat sinyal internet kembali.</span>
        </div>
        <button type="button" onclick="syncOfflineSopQueue()"
                class="bg-amber-600 hover:bg-amber-700 text-white font-semibold text-xs px-4 py-2.5 rounded-xl flex-shrink-0 cursor-pointer">
            Sinkronkan Sekarang
        </button>
    </div>

    <!-- PERMINTAAN PERBAIKAN (RE-WORK) DARI MAJIKAN -->
    @if($openReworks->isNotEmpty())
        <div class="bg-rose-50 border-2 border-rose-300 rounded-3xl p-6 space-y-4 shadow-soft">
            <div class="flex items-start gap-3">
                <div class="w-11 h-11 rounded-2xl bg-rose-600 text-white flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>
                </div>
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-rose-700">Perlu Perbaikan (Re-work Gratis)</span>
                    <h2 class="font-display text-xl font-bold text-ocean-900">Majikan Meminta Perbaikan Item Berikut</h2>
                    <p class="text-sm text-ink-muted">Perbaiki bagian di bawah lalu ambil foto bukti perbaikan dari kamera agar laporan dikirim ulang ke Majikan.</p>
                </div>
            </div>

            <div class="space-y-3">
                @foreach($openReworks as $rw)
                    <div class="bg-white border border-rose-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-1">
                            @if($rw->checklistItem)
                                <span class="text-xs font-semibold text-rose-700 bg-rose-50 px-2.5 py-0.5 rounded-full">
                                    {{ $rw->checklistItem->title }}
                                </span>
                            @endif
                            <p class="text-sm font-semibold text-ocean-900">“{{ $rw->complaint_note }}”</p>
                        </div>
                        <button type="button"
                                onclick="openLiveCamera('rework', 'rework', 'Bukti Perbaikan', 'photo', {{ $rw->id }})"
                                class="bg-rose-600 hover:bg-rose-700 text-white font-semibold text-sm px-5 py-3 rounded-2xl shadow-xs flex-shrink-0 cursor-pointer">
                            Ambil Foto Perbaikan
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- STATUS MENUNGGU KONFIRMASI / SELESAI -->
    @if($isLocked)
        <div class="bg-sage-50 border-2 border-sage-200 rounded-3xl p-6 text-center space-y-3 shadow-soft">
            <div class="w-14 h-14 rounded-2xl bg-sage-600 text-white flex items-center justify-center mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h2 class="font-display text-2xl font-bold text-ocean-900">
                {{ $session->isApproved() ? 'Laporan SOP Disetujui Majikan!' : 'Menunggu Konfirmasi Majikan' }}
            </h2>
            <p class="text-sm text-ink-muted max-w-md mx-auto">
                @if($session->isApproved())
                    Seluruh bukti SOP telah diverifikasi. Anda dapat langsung mencairkan upah bersih 85% di menu Transaksi Mitra.
                @else
                    Foto Before/After &amp; checklist sudah dikirim. Dana otomatis terbuka setelah Majikan konfirmasi atau maksimal pada
                    <strong>{{ optional($session->confirmation_deadline_at)->format('d M Y, H:i') }} WIB</strong>.
                @endif
            </p>
            <a href="{{ route('worker.transaksi') }}"
               class="inline-flex items-center justify-center bg-ocean-600 hover:bg-ocean-700 text-white font-semibold text-sm px-6 py-3 rounded-full shadow-soft">
                Kembali ke Daftar Transaksi
            </a>
        </div>
    @endif

    <!-- ====================================================== -->
    <!-- LANGKAH 1: CHECK-IN LOKASI & TIMESTAMP -->
    <!-- ====================================================== -->
    @if($activeStep === 1)
        <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-ocean-100 shadow-card space-y-6">
            <div class="space-y-1.5">
                <span class="text-xs font-bold uppercase tracking-wider text-ocean-600">Langkah 1 dari 4</span>
                <h2 class="font-display text-2xl font-bold text-ocean-900">Check-in di Lokasi Kerja</h2>
                <p class="text-sm text-ink-muted">
                    Tekan tombol di bawah saat Anda tiba di rumah Majikan. Jam kedatangan dan koordinat GPS akan dicatat otomatis sebagai bukti kedatangan tepat waktu.
                </p>
            </div>

            <div class="bg-ocean-50/70 border border-ocean-200 rounded-2xl p-4 space-y-1 text-sm">
                <p class="font-semibold text-ocean-900">Alamat Penugasan:</p>
                <p class="text-ink-muted">{{ $firstTrx->alamat_pemesan ?? $firstTrx->user->alamat_lengkap ?? '-' }}</p>
                <p class="text-xs text-ocean-700 font-medium">{{ $firstTrx->kabupaten ?? $firstTrx->user->kabupaten ?? '' }}, {{ $firstTrx->provinsi ?? $firstTrx->user->provinsi ?? '' }}</p>
            </div>

            @if($session->special_requests)
                <div class="bg-amber-50 border-2 border-amber-200 rounded-2xl p-4 space-y-1">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Permintaan Khusus Majikan (Wajib Dibaca)</span>
                    <p class="text-sm font-medium text-ocean-900 whitespace-pre-line">{{ $session->special_requests }}</p>
                </div>
            @endif

            @if($session->checked_in_at)
                <div class="bg-sage-50 border border-sage-200 rounded-2xl p-4 flex items-center justify-between gap-3">
                    <div class="text-sm">
                        <p class="font-bold text-sage-800">Sudah Check-in</p>
                        <p class="text-xs text-ink-muted tabular-nums">
                            Pukul {{ $session->checked_in_at->format('H:i:s') }} WIB
                            @if($session->checkin_lat && $session->checkin_lng)
                                · GPS ({{ $session->checkin_lat }}, {{ $session->checkin_lng }})
                            @endif
                        </p>
                    </div>
                    <a href="{{ route('worker.sop.wizard', ['idTransaksi' => $session->id_transaksi, 'date' => $session->work_date->format('Y-m-d'), 'step' => 2]) }}"
                       class="bg-ocean-600 hover:bg-ocean-700 text-white font-semibold text-sm px-5 py-3 rounded-2xl">
                        Lanjut Foto Awal &rarr;
                    </a>
                </div>
            @else
                <form id="checkinForm" action="{{ route('worker.sop.checkin', $session->id_transaksi) }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="hidden" name="sop_session_id" value="{{ $session->id }}">
                    <input type="hidden" name="latitude" id="checkinLat">
                    <input type="hidden" name="longitude" id="checkinLng">
                    <button type="button"
                            id="btnCheckInNow"
                            onclick="submitCheckInWithGps()"
                            class="w-full bg-sage-600 hover:bg-sage-700 text-white font-bold text-base py-4 px-6 rounded-2xl shadow-soft transition-colors flex items-center justify-center gap-2.5 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span id="btnCheckInText">Saya Sudah Tiba &amp; Check-in Sekarang</span>
                    </button>
                    <p id="checkinStatus" class="text-xs text-center text-ink-subtle"></p>
                </form>
            @endif
        </div>
    @endif

    <!-- ====================================================== -->
    <!-- LANGKAH 2: FOTO / VIDEO KONDISI AWAL (BEFORE) -->
    <!-- ====================================================== -->
    @if($activeStep === 2)
        <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-ocean-100 shadow-card space-y-6">
            <div class="space-y-1.5">
                <span class="text-xs font-bold uppercase tracking-wider text-ocean-600">Langkah 2 dari 4</span>
                <h2 class="font-display text-2xl font-bold text-ocean-900">Foto Kondisi Awal (Before)</h2>
                <p class="text-sm text-ink-muted">
                    Ambil foto langsung dari kamera pada 4 area wajib <strong>atau</strong> rekam 1 Video Walk-through singkat (10–15 detik). Foto otomatis diberi cap waktu &amp; GPS.
                </p>
            </div>

            @if(!$session->allow_area_photo)
                <div class="bg-ocean-50 border border-ocean-200 rounded-2xl p-4 text-sm text-ocean-900">
                    Majikan memilih mode privasi tanpa foto area kerja. Anda dapat langsung melanjutkan ke Langkah 3 (Checklist).
                </div>
            @else
                <!-- Alternatif Video Walk-through 10-15 Detik -->
                <div class="bg-ocean-50/70 border-2 border-ocean-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="text-xs font-bold uppercase text-ocean-700">Alternatif Cepat</span>
                        <p class="text-sm font-bold text-ocean-900">Video Walk-through Kondisi Awal (Maks. 15 Detik)</p>
                        <p class="text-xs text-ink-muted">Rekam sekilas kondisi ruangan saat tiba sebagai pengganti foto 4 area.</p>
                    </div>
                    <button type="button"
                            onclick="openLiveCamera('before', 'walkthrough', 'Video Walk-through Awal', 'video')"
                            class="bg-ocean-600 hover:bg-ocean-700 text-white font-semibold text-sm px-4 py-3 rounded-2xl flex-shrink-0 cursor-pointer">
                        Rekam Video 15d
                    </button>
                </div>

                <!-- Grid 4 Area Wajib Terpandu -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($requiredAreas as $areaKey => $areaLabel)
                        @php
                            $areaPhotos = $beforeEvidences->where('area_key', $areaKey);
                        @endphp
                        <div class="border-2 {{ $areaPhotos->isNotEmpty() ? 'border-sage-300 bg-sage-50/40' : 'border-ocean-100 bg-white' }} rounded-2xl p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="font-display font-bold text-lg text-ocean-900">{{ $areaLabel }}</span>
                                @if($areaPhotos->isNotEmpty())
                                    <span class="text-xs font-bold text-sage-800 bg-sage-100 px-2.5 py-1 rounded-full">✓ Terfoto ({{ $areaPhotos->count() }})</span>
                                @else
                                    <span class="text-xs font-semibold text-amber-800 bg-amber-50 px-2.5 py-1 rounded-full">Wajib</span>
                                @endif
                            </div>

                            @if($areaPhotos->isNotEmpty())
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach($areaPhotos as $ev)
                                        <img src="{{ route('sop.evidence.show', $ev->id) }}" alt="{{ $areaLabel }}" class="w-full h-24 object-cover rounded-xl border border-sage-200">
                                    @endforeach
                                </div>
                            @endif

                            <button type="button"
                                    onclick="openLiveCamera('before', '{{ $areaKey }}', '{{ $areaLabel }} (Awal)', 'photo')"
                                    class="w-full {{ $areaPhotos->isNotEmpty() ? 'bg-white border border-ocean-300 text-ocean-800 hover:bg-ocean-50' : 'bg-ocean-600 hover:bg-ocean-700 text-white' }} font-semibold text-sm py-3 px-4 rounded-xl transition-colors cursor-pointer">
                                {{ $areaPhotos->isNotEmpty() ? 'Tambah Foto ' . $areaLabel : 'Buka Kamera: ' . $areaLabel }}
                            </button>
                        </div>
                    @endforeach
                </div>

                <!-- Foto Kondisi Barang Berharga (Hanya jika Majikan mengizinkan) -->
                @if($session->allow_valuables_photo)
                    <div class="border-2 border-amber-200 bg-amber-50/50 rounded-2xl p-4 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <span class="text-xs font-bold uppercase text-amber-800">Diizinkan Majikan (Opsional)</span>
                                <h3 class="font-display font-bold text-lg text-ocean-900">Foto Kondisi Barang Berharga di Awal</h3>
                                <p class="text-xs text-ink-muted">Melindungi Anda &amp; Majikan dari sengketa kerusakan barang rentan.</p>
                            </div>
                            <button type="button"
                                    onclick="openLiveCamera('valuables', 'barang_berharga', 'Kondisi Barang Berharga', 'photo')"
                                    class="bg-amber-600 hover:bg-amber-700 text-white font-semibold text-sm px-4 py-3 rounded-xl flex-shrink-0 cursor-pointer">
                                Foto Barang Berharga
                            </button>
                        </div>
                        @if($valuablesEvidences->isNotEmpty())
                            <div class="flex flex-wrap gap-2">
                                @foreach($valuablesEvidences as $ev)
                                    <img src="{{ route('sop.evidence.show', $ev->id) }}" alt="Barang Berharga" class="w-24 h-24 object-cover rounded-xl border border-amber-300">
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif
            @endif

            <div class="pt-4 border-t border-ocean-100 flex items-center justify-between gap-3">
                <a href="{{ route('worker.sop.wizard', ['idTransaksi' => $session->id_transaksi, 'date' => $session->work_date->format('Y-m-d'), 'step' => 1]) }}"
                   class="text-sm font-semibold text-ocean-700 hover:text-ocean-900">
                    &larr; Check-in
                </a>
                <a href="{{ route('worker.sop.wizard', ['idTransaksi' => $session->id_transaksi, 'date' => $session->work_date->format('Y-m-d'), 'step' => 3]) }}"
                   class="bg-ocean-600 hover:bg-ocean-700 text-white font-bold text-sm px-6 py-3.5 rounded-2xl shadow-soft">
                    Lanjut ke Checklist Kerja &rarr;
                </a>
            </div>
        </div>
    @endif

    <!-- ====================================================== -->
    <!-- LANGKAH 3: CHECKLIST SOP DIGITAL & PERMINTAAN KHUSUS -->
    <!-- ====================================================== -->
    @if($activeStep === 3)
        <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-ocean-100 shadow-card space-y-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-ocean-600">Langkah 3 dari 4</span>
                    <h2 class="font-display text-2xl font-bold text-ocean-900">Checklist Kerja Digital</h2>
                </div>
                <div class="text-right tabular-nums">
                    <span id="checklistProgressPct" class="font-display text-2xl font-bold text-sage-700">{{ $completionPct }}%</span>
                    <span class="block text-xs text-ink-subtle">Tuntas</span>
                </div>
            </div>

            <div class="w-full bg-ocean-100 rounded-full h-3 overflow-hidden">
                <div id="checklistProgressBar" class="bg-sage-600 h-3 rounded-full transition-all duration-300" style="width: {{ $completionPct }}%"></div>
            </div>

            <div class="space-y-3">
                @foreach($checklistItems as $item)
                    <label class="flex items-start gap-4 p-4 rounded-2xl border-2 cursor-pointer transition-colors {{ $item->is_custom_request ? 'border-amber-300 bg-amber-50/60' : ($item->is_checked ? 'border-sage-300 bg-sage-50/50' : 'border-ocean-100 bg-white hover:border-ocean-300') }}">
                        <input type="checkbox"
                               class="mt-0.5 w-6 h-6 rounded-lg text-sage-600 border-ocean-300 focus:ring-sage-500 flex-shrink-0"
                               {{ $item->is_checked ? 'checked' : '' }}
                               {{ $isLocked ? 'disabled' : '' }}
                               onchange="toggleChecklistItem({{ $item->id }}, this.checked, this)">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 mb-0.5">
                                <span class="text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full {{ $item->is_custom_request ? 'bg-amber-200 text-amber-900' : 'bg-ocean-100 text-ocean-800' }}">
                                    {{ $item->is_custom_request ? 'Permintaan Khusus Majikan' : ($areaLabels[$item->area_key] ?? ucfirst($item->area_key)) }}
                                </span>
                            </div>
                            <span class="block text-base font-semibold text-ocean-900 leading-snug">{{ $item->title }}</span>
                        </div>
                    </label>
                @endforeach
            </div>

            <div class="pt-4 border-t border-ocean-100 flex items-center justify-between gap-3">
                <a href="{{ route('worker.sop.wizard', ['idTransaksi' => $session->id_transaksi, 'date' => $session->work_date->format('Y-m-d'), 'step' => 2]) }}"
                   class="text-sm font-semibold text-ocean-700 hover:text-ocean-900">
                    &larr; Foto Awal
                </a>
                <a href="{{ route('worker.sop.wizard', ['idTransaksi' => $session->id_transaksi, 'date' => $session->work_date->format('Y-m-d'), 'step' => 4]) }}"
                   class="bg-ocean-600 hover:bg-ocean-700 text-white font-bold text-sm px-6 py-3.5 rounded-2xl shadow-soft">
                    Lanjut Foto Akhir &amp; Selesai &rarr;
                </a>
            </div>
        </div>
    @endif

    <!-- ====================================================== -->
    <!-- LANGKAH 4: FOTO / VIDEO KONDISI AKHIR (AFTER) & CHECK-OUT -->
    <!-- ====================================================== -->
    @if($activeStep === 4)
        <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-ocean-100 shadow-card space-y-6">
            <div class="space-y-1.5">
                <span class="text-xs font-bold uppercase tracking-wider text-ocean-600">Langkah 4 dari 4</span>
                <h2 class="font-display text-2xl font-bold text-ocean-900">Foto Kondisi Akhir (After) &amp; Check-out</h2>
                <p class="text-sm text-ink-muted">
                    Ambil foto hasil akhir per area (atau video walk-through 10–15 detik), lalu tekan <strong>Kirim Laporan &amp; Check-out</strong> agar Majikan dapat mengonfirmasi dan membuka pencairan dana Rekber.
                </p>
            </div>

            @if($session->allow_area_photo)
                <div class="bg-ocean-50/70 border-2 border-ocean-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="text-xs font-bold uppercase text-ocean-700">Alternatif Cepat</span>
                        <p class="text-sm font-bold text-ocean-900">Video Walk-through Hasil Akhir (Maks. 15 Detik)</p>
                    </div>
                    <button type="button"
                            onclick="openLiveCamera('after', 'walkthrough', 'Video Walk-through Akhir', 'video')"
                            class="bg-ocean-600 hover:bg-ocean-700 text-white font-semibold text-sm px-4 py-3 rounded-2xl flex-shrink-0 cursor-pointer">
                        Rekam Video 15d
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($requiredAreas as $areaKey => $areaLabel)
                        @php
                            $areaPhotos = $afterEvidences->where('area_key', $areaKey);
                        @endphp
                        <div class="border-2 {{ $areaPhotos->isNotEmpty() ? 'border-sage-300 bg-sage-50/40' : 'border-ocean-100 bg-white' }} rounded-2xl p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="font-display font-bold text-lg text-ocean-900">{{ $areaLabel }}</span>
                                @if($areaPhotos->isNotEmpty())
                                    <span class="text-xs font-bold text-sage-800 bg-sage-100 px-2.5 py-1 rounded-full">✓ Terfoto ({{ $areaPhotos->count() }})</span>
                                @else
                                    <span class="text-xs font-semibold text-amber-800 bg-amber-50 px-2.5 py-1 rounded-full">Wajib</span>
                                @endif
                            </div>

                            @if($areaPhotos->isNotEmpty())
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach($areaPhotos as $ev)
                                        <img src="{{ route('sop.evidence.show', $ev->id) }}" alt="{{ $areaLabel }}" class="w-full h-24 object-cover rounded-xl border border-sage-200">
                                    @endforeach
                                </div>
                            @endif

                            <button type="button"
                                    onclick="openLiveCamera('after', '{{ $areaKey }}', '{{ $areaLabel }} (Akhir)', 'photo')"
                                    class="w-full {{ $areaPhotos->isNotEmpty() ? 'bg-white border border-ocean-300 text-ocean-800 hover:bg-ocean-50' : 'bg-ocean-600 hover:bg-ocean-700 text-white' }} font-semibold text-sm py-3 px-4 rounded-xl transition-colors cursor-pointer">
                                {{ $areaPhotos->isNotEmpty() ? 'Tambah Foto ' . $areaLabel : 'Buka Kamera: ' . $areaLabel }}
                            </button>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Ringkasan Syarat Check-out -->
            <div class="bg-ocean-50/60 border border-ocean-200 rounded-2xl p-4 space-y-2 text-sm">
                <p class="font-bold text-ocean-900">Kelengkapan Syarat Pencairan Rekber:</p>
                <ul class="space-y-1 text-xs sm:text-sm">
                    <li class="{{ $session->checked_in_at ? 'text-sage-700 font-semibold' : 'text-rose-700' }}">
                        {{ $session->checked_in_at ? '✓' : '✗' }} Check-in lokasi &amp; waktu
                    </li>
                    <li class="{{ $hasBefore ? 'text-sage-700 font-semibold' : 'text-rose-700' }}">
                        {{ $hasBefore ? '✓' : '✗' }} Foto/Video kondisi awal (Before)
                    </li>
                    <li class="{{ $allChecklistDone ? 'text-sage-700 font-semibold' : 'text-rose-700' }}">
                        {{ $allChecklistDone ? '✓' : '✗' }} Seluruh checklist SOP wajib &amp; permintaan khusus
                    </li>
                    <li class="{{ $hasAfter ? 'text-sage-700 font-semibold' : 'text-rose-700' }}">
                        {{ $hasAfter ? '✓' : '✗' }} Foto/Video kondisi akhir (After)
                    </li>
                </ul>
            </div>

            @if(!$isLocked)
                <form id="checkoutForm" action="{{ route('worker.sop.checkout', $session->id_transaksi) }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="hidden" name="sop_session_id" value="{{ $session->id }}">
                    <input type="hidden" name="latitude" id="checkoutLat">
                    <input type="hidden" name="longitude" id="checkoutLng">
                    <button type="button"
                            onclick="submitCheckOutWithGps()"
                            class="w-full bg-sage-600 hover:bg-sage-700 text-white font-bold text-base py-4 px-6 rounded-2xl shadow-soft transition-colors cursor-pointer">
                        Kirim Laporan Kerja &amp; Check-out Sekarang
                    </button>
                </form>
            @endif
        </div>
    @endif

</div>

<!-- MODAL KAMERA LIVE (ANTI-GALERI + WATERMARK TIMESTAMP & GPS + VIDEO 15 DETIK) -->
<div id="liveCameraModal" class="hidden fixed inset-0 z-50 bg-slate-950/90 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl">
        <div class="px-5 py-4 bg-ocean-800 text-white flex items-center justify-between">
            <div>
                <span class="text-[11px] uppercase tracking-wider text-ocean-200 font-semibold">Kamera Live MyBantu (Anti-Galeri)</span>
                <h3 id="cameraModalTitle" class="font-display font-bold text-lg">Ambil Foto Bukti</h3>
            </div>
            <button type="button" onclick="closeLiveCamera()" class="text-white/80 hover:text-white text-2xl leading-none px-2 cursor-pointer">&times;</button>
        </div>

        <div class="relative bg-black aspect-[4/3] flex items-center justify-center overflow-hidden">
            <video id="liveCameraPreview" autoplay playsinline muted class="w-full h-full object-cover"></video>
            <canvas id="captureCanvas" class="hidden"></canvas>
            <div id="cameraWatermarkPreview" class="absolute bottom-2 left-2 right-2 bg-black/65 text-white text-[11px] font-mono px-3 py-1.5 rounded-lg flex items-center justify-between">
                <span id="wmTime">--:--:--</span>
                <span id="wmGps">Mendeteksi GPS...</span>
            </div>
            <div id="videoCountdownBadge" class="hidden absolute top-3 right-3 bg-rose-600 text-white font-mono font-bold text-sm px-3 py-1 rounded-full">
                REC 00:15
            </div>
        </div>

        <div class="p-5 space-y-3">
            <p id="cameraStatusText" class="text-xs text-ink-muted text-center">
                Arahkan kamera ke area kerja. Cap waktu &amp; lokasi ditempel otomatis pada hasil bukti.
            </p>

            <div id="photoActionRow" class="flex items-center gap-3">
                <button type="button" id="btnSnapPhoto" onclick="captureAndUploadPhoto()"
                        class="flex-1 bg-sage-600 hover:bg-sage-700 text-white font-bold py-3.5 px-5 rounded-2xl text-sm shadow-soft cursor-pointer">
                    Ambil &amp; Simpan Foto
                </button>
            </div>

            <div id="videoActionRow" class="hidden flex items-center gap-3">
                <button type="button" id="btnStartRec" onclick="startVideoRecording()"
                        class="flex-1 bg-rose-600 hover:bg-rose-700 text-white font-bold py-3.5 px-5 rounded-2xl text-sm shadow-soft cursor-pointer">
                    Mulai Rekam (Maks. 15 Detik)
                </button>
                <button type="button" id="btnStopRec" onclick="stopVideoRecording()"
                        class="hidden flex-1 bg-ocean-700 hover:bg-ocean-800 text-white font-bold py-3.5 px-5 rounded-2xl text-sm shadow-soft cursor-pointer">
                    Selesai &amp; Simpan Video
                </button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/sop-offline-queue.js') }}"></script>
<script>
    const SOP_CSRF = @json(csrf_token());
    const SOP_SESSION_ID = @json($session->id);
    const SOP_EVIDENCE_URL = @json(route('worker.sop.evidence', $session->id_transaksi));
    const SOP_CHECKLIST_URL = @json(route('worker.sop.checklist', $session->id_transaksi));

    let activeStream = null;
    let mediaRecorder = null;
    let recordedChunks = [];
    let recTimerInterval = null;
    let recSeconds = 0;
    let wmInterval = null;
    let currentCoords = { lat: null, lng: null };
    let captureContext = { phase: 'before', areaKey: 'dapur', label: '', mediaType: 'photo', reworkId: null };

    function refreshGpsSilently() {
        if (!navigator.geolocation) return;
        navigator.geolocation.getCurrentPosition(
            function (pos) {
                currentCoords.lat = Number(pos.coords.latitude.toFixed(6));
                currentCoords.lng = Number(pos.coords.longitude.toFixed(6));
                const gpsEl = document.getElementById('wmGps');
                if (gpsEl) gpsEl.textContent = `GPS ${currentCoords.lat}, ${currentCoords.lng}`;
            },
            function () {
                const gpsEl = document.getElementById('wmGps');
                if (gpsEl) gpsEl.textContent = 'GPS tidak aktif';
            },
            { enableHighAccuracy: true, timeout: 7000, maximumAge: 30000 }
        );
    }

    function submitCheckInWithGps() {
        const btnText = document.getElementById('btnCheckInText');
        const statusEl = document.getElementById('checkinStatus');
        if (btnText) btnText.textContent = 'Mencatat Lokasi & Waktu...';

        const submitNow = function (lat, lng) {
            if (lat !== null) document.getElementById('checkinLat').value = lat;
            if (lng !== null) document.getElementById('checkinLng').value = lng;
            document.getElementById('checkinForm').submit();
        };

        if (!navigator.geolocation) {
            submitNow(null, null);
            return;
        }

        navigator.geolocation.getCurrentPosition(
            (pos) => submitNow(pos.coords.latitude.toFixed(6), pos.coords.longitude.toFixed(6)),
            () => {
                if (statusEl) statusEl.textContent = 'GPS tidak tersedia, tetap mencatat jam check-in...';
                submitNow(null, null);
            },
            { enableHighAccuracy: true, timeout: 6000 }
        );
    }

    function submitCheckOutWithGps() {
        const submitNow = function (lat, lng) {
            if (lat !== null) document.getElementById('checkoutLat').value = lat;
            if (lng !== null) document.getElementById('checkoutLng').value = lng;
            document.getElementById('checkoutForm').submit();
        };

        if (!navigator.geolocation) {
            submitNow(null, null);
            return;
        }

        navigator.geolocation.getCurrentPosition(
            (pos) => submitNow(pos.coords.latitude.toFixed(6), pos.coords.longitude.toFixed(6)),
            () => submitNow(null, null),
            { enableHighAccuracy: true, timeout: 5000 }
        );
    }

    async function openLiveCamera(phase, areaKey, label, mediaType, reworkId = null) {
        captureContext = { phase, areaKey, label, mediaType, reworkId };
        document.getElementById('cameraModalTitle').textContent = label;
        document.getElementById('liveCameraModal').classList.remove('hidden');
        document.getElementById('photoActionRow').classList.toggle('hidden', mediaType !== 'photo');
        document.getElementById('videoActionRow').classList.toggle('hidden', mediaType !== 'video');
        document.getElementById('btnStartRec').classList.remove('hidden');
        document.getElementById('btnStopRec').classList.add('hidden');
        document.getElementById('videoCountdownBadge').classList.add('hidden');

        refreshGpsSilently();
        wmInterval = setInterval(() => {
            const now = new Date();
            document.getElementById('wmTime').textContent = now.toLocaleString('id-ID');
        }, 500);

        try {
            activeStream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 }, height: { ideal: 960 } },
                audio: mediaType === 'video'
            });
            document.getElementById('liveCameraPreview').srcObject = activeStream;
        } catch (err) {
            document.getElementById('cameraStatusText').textContent = 'Kamera tidak dapat dibuka (' + err.message + '). Pastikan izin kamera aktif pada browser.';
        }
    }

    function closeLiveCamera() {
        if (wmInterval) clearInterval(wmInterval);
        if (recTimerInterval) clearInterval(recTimerInterval);
        if (mediaRecorder && mediaRecorder.state === 'recording') {
            mediaRecorder.stop();
        }
        if (activeStream) {
            activeStream.getTracks().forEach((t) => t.stop());
            activeStream = null;
        }
        document.getElementById('liveCameraModal').classList.add('hidden');
    }

    async function captureAndUploadPhoto() {
        const video = document.getElementById('liveCameraPreview');
        const canvas = document.getElementById('captureCanvas');
        const statusEl = document.getElementById('cameraStatusText');

        if (!video.videoWidth) {
            statusEl.textContent = 'Kamera belum siap, tunggu sebentar.';
            return;
        }

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        // Tempel Watermark Cap Waktu & GPS permanen di foto
        const nowStr = new Date().toLocaleString('id-ID');
        const gpsStr = currentCoords.lat ? `GPS: ${currentCoords.lat}, ${currentCoords.lng}` : 'GPS: tidak aktif';
        const barHeight = Math.max(44, Math.round(canvas.height * 0.08));
        ctx.fillStyle = 'rgba(15, 23, 42, 0.72)';
        ctx.fillRect(0, canvas.height - barHeight, canvas.width, barHeight);
        ctx.fillStyle = '#ffffff';
        ctx.font = `bold ${Math.max(15, Math.round(barHeight * 0.36))}px sans-serif`;
        ctx.fillText(`MyBantu SOP | ${captureContext.label} | ${nowStr} | ${gpsStr}`, 14, canvas.height - Math.round(barHeight * 0.34));

        statusEl.textContent = 'Menyimpan foto bukti...';

        canvas.toBlob(async function (blob) {
            await sendOrQueueEvidence(blob, `sop_${captureContext.areaKey}_${Date.now()}.jpg`, null);
        }, 'image/jpeg', 0.82);
    }

    function startVideoRecording() {
        if (!activeStream) return;
        recordedChunks = [];
        recSeconds = 0;

        try {
            mediaRecorder = new MediaRecorder(activeStream, { mimeType: 'video/webm' });
        } catch (e) {
            mediaRecorder = new MediaRecorder(activeStream);
        }

        mediaRecorder.ondataavailable = (e) => {
            if (e.data && e.data.size > 0) recordedChunks.push(e.data);
        };
        mediaRecorder.onstop = async () => {
            const blob = new Blob(recordedChunks, { type: mediaRecorder.mimeType || 'video/webm' });
            await sendOrQueueEvidence(blob, `walkthrough_${captureContext.phase}_${Date.now()}.webm`, Math.max(1, Math.min(15, recSeconds)));
        };

        mediaRecorder.start();
        document.getElementById('btnStartRec').classList.add('hidden');
        document.getElementById('btnStopRec').classList.remove('hidden');
        const badge = document.getElementById('videoCountdownBadge');
        badge.classList.remove('hidden');

        recTimerInterval = setInterval(() => {
            recSeconds++;
            const rem = Math.max(0, 15 - recSeconds);
            badge.textContent = `REC 00:${String(rem).padStart(2, '0')}`;
            if (recSeconds >= 15) {
                stopVideoRecording();
            }
        }, 1000);
    }

    function stopVideoRecording() {
        if (recTimerInterval) clearInterval(recTimerInterval);
        if (mediaRecorder && mediaRecorder.state === 'recording') {
            mediaRecorder.stop();
        }
    }

    async function sendOrQueueEvidence(blob, filename, durationSeconds) {
        const fields = {
            sop_session_id: String(SOP_SESSION_ID),
            phase: captureContext.phase,
            area_key: captureContext.areaKey,
            media_type: captureContext.mediaType,
            capture_source: 'camera_live',
            captured_at: new Date().toISOString(),
            latitude: currentCoords.lat ?? '',
            longitude: currentCoords.lng ?? '',
            duration_seconds: durationSeconds ?? '',
            rework_id: captureContext.reworkId ?? '',
        };

        const fd = new FormData();
        fd.append('_token', SOP_CSRF);
        Object.entries(fields).forEach(([k, v]) => {
            if (v !== '') fd.append(k, v);
        });
        fd.append('media', blob, filename);

        try {
            if (!navigator.onLine) throw new Error('offline');
            const res = await fetch(SOP_EVIDENCE_URL, {
                method: 'POST',
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': SOP_CSRF },
                body: fd,
            });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Gagal mengunggah bukti.');
            closeLiveCamera();
            window.location.reload();
        } catch (err) {
            if (window.MyBantuSopOfflineQueue) {
                await window.MyBantuSopOfflineQueue.enqueue({
                    type: 'evidence',
                    url: SOP_EVIDENCE_URL,
                    fields,
                    blob,
                    filename,
                });
                closeLiveCamera();
                await refreshOfflineBanner();
            } else {
                document.getElementById('cameraStatusText').textContent = 'Gagal mengunggah: ' + err.message;
            }
        }
    }

    async function toggleChecklistItem(itemId, isChecked) {
        const payload = {
            sop_session_id: SOP_SESSION_ID,
            item_id: itemId,
            is_checked: isChecked,
        };

        try {
            if (!navigator.onLine) throw new Error('offline');
            const res = await fetch(SOP_CHECKLIST_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': SOP_CSRF,
                },
                body: JSON.stringify(payload),
            });
            if (!res.ok) throw new Error('network');
            const data = await res.json();
            if (typeof data.completion_percent === 'number') {
                document.getElementById('checklistProgressPct').textContent = data.completion_percent + '%';
                document.getElementById('checklistProgressBar').style.width = data.completion_percent + '%';
            }
        } catch (err) {
            if (window.MyBantuSopOfflineQueue) {
                await window.MyBantuSopOfflineQueue.enqueue({
                    type: 'checklist',
                    url: SOP_CHECKLIST_URL,
                    payload,
                });
                await refreshOfflineBanner();
            }
        }
    }

    async function refreshOfflineBanner() {
        if (!window.MyBantuSopOfflineQueue) return;
        const pending = await window.MyBantuSopOfflineQueue.getAllPending();
        const banner = document.getElementById('offlineQueueBanner');
        const text = document.getElementById('offlineQueueText');
        if (pending.length > 0 || !navigator.onLine) {
            banner.classList.remove('hidden');
            text.textContent = pending.length > 0
                ? `${pending.length} data SOP tersimpan lokal di HP dan menunggu sinkronisasi ke server.`
                : 'Koneksi internet terputus. Perubahan checklist & foto akan disimpan sementara di HP.';
        } else {
            banner.classList.add('hidden');
        }
    }

    async function syncOfflineSopQueue() {
        if (!window.MyBantuSopOfflineQueue) return;
        const result = await window.MyBantuSopOfflineQueue.syncAll(SOP_CSRF);
        await refreshOfflineBanner();
        if (result.synced > 0) {
            window.location.reload();
        }
    }

    window.addEventListener('online', syncOfflineSopQueue);
    window.addEventListener('offline', refreshOfflineBanner);
    document.addEventListener('DOMContentLoaded', refreshOfflineBanner);
</script>
@endsection
