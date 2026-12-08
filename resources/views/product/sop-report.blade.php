@extends('layouts.app')

@section('title', 'Laporan Pekerjaan SOP #' . $firstTrx->id_transaksi . ' — MyBantu')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-7">

    <!-- HEADER BANNER -->
    <div class="ocean-banner rounded-3xl p-6 sm:p-8 text-white shadow-card space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('transaksi') }}"
               class="inline-flex items-center gap-1.5 text-sm font-semibold bg-white/15 hover:bg-white/25 border border-white/25 px-4 py-2 rounded-full transition-colors">
                &larr; Daftar Pesanan
            </a>
            <div class="flex items-center gap-2">
                <a href="{{ route('transaksi.sop.history') }}"
                   class="text-xs sm:text-sm font-semibold bg-white/15 hover:bg-white/25 border border-white/25 px-4 py-2 rounded-full transition-colors">
                    Riwayat Semua Laporan
                </a>
                @if($waSummary)
                    <a href="https://wa.me/?text={{ urlencode($waSummary) }}" target="_blank" rel="noopener noreferrer"
                       class="text-xs sm:text-sm font-bold bg-sage-600 hover:bg-sage-700 text-white px-4 py-2 rounded-full shadow-soft transition-colors">
                        Kirim Ringkasan ke WA
                    </a>
                @endif
            </div>
        </div>

        <div class="space-y-1">
            <span class="font-mono text-xs bg-white/15 border border-white/25 px-3 py-1 rounded-full">#{{ $firstTrx->id_transaksi }}</span>
            <h1 class="font-display text-2xl sm:text-3xl font-bold pt-1">
                Laporan Bukti Kerja SOP — {{ $firstTrx->worker->fullname ?? 'Mitra ART' }}
            </h1>
            <p class="text-sm text-ocean-100">
                Pantau foto Before &amp; After per area, checklist SOP, jam check-in/out, serta ajukan perbaikan bila ada yang kurang sebelum dana Rekber cair.
            </p>
        </div>

        @if($allSessions->count() > 1)
            <div class="flex flex-wrap items-center gap-2 pt-1">
                @foreach($allSessions as $s)
                    <a href="{{ route('transaksi.sop.report', ['idTransaksi' => $firstTrx->id_transaksi, 'date' => $s->work_date->format('Y-m-d')]) }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition-colors {{ ($session && $s->id === $session->id) ? 'bg-white text-ocean-900 border-white' : 'bg-white/15 text-white border-white/25 hover:bg-white/25' }}">
                        Hari {{ $loop->iteration }} · {{ $s->work_date->format('d M') }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    @if(!$session)
        <div class="bg-white rounded-3xl p-10 text-center border-2 border-ocean-100 shadow-soft space-y-3">
            <h2 class="font-display text-xl font-bold text-ocean-900">Laporan SOP Belum Dimulai</h2>
            <p class="text-sm text-ink-muted max-w-md mx-auto">
                Sesi bukti kerja SOP akan muncul otomatis saat pesanan mulai dikerjakan oleh Mitra ART.
            </p>
        </div>
    @else
        @php
            $beforeEv = $session->evidences->where('phase', 'before');
            $afterEv = $session->evidences->where('phase', 'after');
            $valuablesEv = $session->evidences->where('phase', 'valuables');
            $reworkEv = $session->evidences->where('phase', 'rework');
            $pct = $session->checklistCompletionPercent();
            $statusBadge = match ($session->status) {
                'approved', 'auto_approved' => ['Disetujui & Selesai', 'bg-sage-100 text-sage-800 border-sage-200'],
                'awaiting_confirmation' => ['Menunggu Konfirmasi Anda', 'bg-amber-100 text-amber-900 border-amber-200'],
                'rework_requested' => ['Sedang Diperbaiki ART (Re-work)', 'bg-rose-100 text-rose-800 border-rose-200'],
                'checked_in', 'in_progress' => ['ART Sedang Bekerja', 'bg-ocean-100 text-ocean-800 border-ocean-200'],
                default => ['Menunggu Check-in ART', 'bg-skycanvas text-ink-muted border-ocean-200'],
            };
        @endphp

        <!-- RINGKASAN STATUS + AKSI KONFIRMASI / ADA YANG KURANG -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-ocean-200/80 shadow-card space-y-5">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1">
                    <span class="inline-flex items-center text-xs font-bold border px-3.5 py-1 rounded-full {{ $statusBadge[1] }}">
                        {{ $statusBadge[0] }}
                    </span>
                    <p class="text-sm text-ink-muted pt-1">
                        Tanggal Kerja: <strong class="text-ocean-900">{{ $session->work_date->format('d F Y') }}</strong>
                        @if($session->status === 'awaiting_confirmation' && $session->confirmation_deadline_at)
                            · Batas konfirmasi 24 jam: <strong class="text-amber-800">{{ $session->confirmation_deadline_at->format('d M Y, H:i') }} WIB</strong>
                        @endif
                    </p>
                </div>

                @if(in_array($session->status, ['awaiting_confirmation', 'in_progress', 'rework_requested'], true))
                    <div class="flex flex-wrap items-center gap-2.5">
                        <form action="{{ route('transaksi.sop.approve', $session->id_transaksi) }}" method="POST"
                              onsubmit="return confirm('Konfirmasi seluruh pekerjaan sudah sesuai? Dana Rekening Bersama akan dibuka untuk Mitra ART.')">
                            @csrf
                            <input type="hidden" name="sop_session_id" value="{{ $session->id }}">
                            <button type="submit"
                                    class="bg-sage-600 hover:bg-sage-700 text-white font-bold text-sm px-5 py-3 rounded-2xl shadow-soft transition-colors cursor-pointer">
                                ✓ Konfirmasi Selesai &amp; Cairkan Rekber
                            </button>
                        </form>

                        <button type="button"
                                onclick="document.getElementById('reworkBox').classList.toggle('hidden')"
                                class="bg-rose-50 hover:bg-rose-100 text-rose-800 border-2 border-rose-200 font-bold text-sm px-5 py-3 rounded-2xl transition-colors cursor-pointer">
                            Ada yang Kurang (Re-work)
                        </button>
                    </div>
                @endif
            </div>

            <!-- 4 METRIK RINGKAS -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 text-sm">
                <div class="bg-ocean-50/60 border border-ocean-100 rounded-2xl p-4">
                    <span class="text-xs text-ink-subtle block">Check-in Lokasi</span>
                    <span class="font-bold text-ocean-900 mt-1 block tabular-nums">
                        {{ $session->checked_in_at ? $session->checked_in_at->format('H:i') . ' WIB' : 'Belum Check-in' }}
                    </span>
                    @if($session->checkin_distance_km !== null)
                        <span class="text-[11px] text-ink-muted">Jarak GPS ~{{ $session->checkin_distance_km }} km</span>
                    @endif
                </div>
                <div class="bg-ocean-50/60 border border-ocean-100 rounded-2xl p-4">
                    <span class="text-xs text-ink-subtle block">Check-out Selesai</span>
                    <span class="font-bold text-ocean-900 mt-1 block tabular-nums">
                        {{ $session->checked_out_at ? $session->checked_out_at->format('H:i') . ' WIB' : 'Belum Check-out' }}
                    </span>
                </div>
                <div class="bg-sage-50/70 border border-sage-200 rounded-2xl p-4">
                    <span class="text-xs text-sage-800 block">Kepatuhan Checklist</span>
                    <span class="font-display text-2xl font-bold text-sage-800 mt-0.5 block tabular-nums">{{ $pct }}%</span>
                </div>
                <div class="bg-ocean-50/60 border border-ocean-100 rounded-2xl p-4">
                    <span class="text-xs text-ink-subtle block">Bukti Kamera Live</span>
                    <span class="font-display text-2xl font-bold text-ocean-900 mt-0.5 block tabular-nums">{{ $session->evidences->count() }}</span>
                    <span class="text-[11px] text-ink-subtle">Privat · Auto-hapus 30 hari</span>
                </div>
            </div>

            <!-- FORM KOMPLAIN "ADA YANG KURANG" (RE-WORK) -->
            <div id="reworkBox" class="hidden pt-4 border-t-2 border-rose-100">
                <form action="{{ route('transaksi.sop.rework', $session->id_transaksi) }}" method="POST" class="bg-rose-50/60 border border-rose-200 rounded-2xl p-5 space-y-4">
                    @csrf
                    <input type="hidden" name="sop_session_id" value="{{ $session->id }}">
                    <div>
                        <h3 class="font-display text-lg font-bold text-rose-900">Laporkan Item yang Kurang (Re-work Tanpa Biaya Tambahan)</h3>
                        <p class="text-xs text-ink-muted">Pencairan dana Rekber akan ditahan sampai ART menyelesaikan perbaikan dan mengunggah foto bukti perbaikan.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label for="reworkItemSelect" class="block text-xs font-semibold text-ocean-900 mb-1">Pilih Item Checklist Terkait (Opsional)</label>
                            <select name="sop_checklist_item_id" id="reworkItemSelect"
                                    class="w-full bg-white border border-rose-200 rounded-xl px-3.5 py-2.5 text-sm text-ocean-900">
                                <option value="">-- Umum / Semua Area --</option>
                                @foreach($session->checklistItems as $item)
                                    <option value="{{ $item->id }}">{{ $item->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="complaint_note" class="block text-xs font-semibold text-ocean-900 mb-1">Detail Bagian yang Perlu Diperbaiki</label>
                            <input type="text" name="complaint_note" id="complaint_note" required
                                   placeholder="Contoh: Bagian bawah meja dapur masih berdebu"
                                   class="w-full bg-white border border-rose-200 rounded-xl px-3.5 py-2.5 text-sm text-ocean-900">
                        </div>
                    </div>
                    <button type="submit"
                            class="bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm px-5 py-2.5 rounded-xl cursor-pointer">
                        Kirim Permintaan Perbaikan ke ART
                    </button>
                </form>
            </div>
        </div>

        <!-- PERBANDINGAN FOTO / VIDEO BEFORE VS AFTER PER AREA -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-ocean-100 shadow-soft space-y-5">
            <div>
                <h2 class="font-display text-2xl font-bold text-ocean-900">Bukti Foto &amp; Video (Before vs After)</h2>
                <p class="text-sm text-ink-muted">Semua media diambil langsung via kamera aplikasi dengan cap waktu &amp; koordinat GPS dan disimpan privat khusus Anda.</p>
            </div>

            <!-- Video Walk-through jika ada -->
            @php
                $walkthroughs = $session->evidences->where('area_key', 'walkthrough');
            @endphp
            @if($walkthroughs->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($walkthroughs as $vid)
                        <div class="border border-ocean-200 rounded-2xl p-4 bg-ocean-50/40 space-y-2">
                            <div class="flex items-center justify-between text-xs font-bold">
                                <span class="text-ocean-900">Video Walk-through ({{ strtoupper($vid->phase) }})</span>
                                <span class="text-ink-subtle tabular-nums">{{ $vid->captured_at->format('d/m/Y H:i') }}</span>
                            </div>
                            @if($vid->isPurged())
                                <p class="text-xs text-ink-subtle py-6 text-center bg-white rounded-xl">Media telah dihapus otomatis setelah 30 hari (kebijakan privasi).</p>
                            @else
                                <video controls class="w-full rounded-xl bg-black max-h-64">
                                    <source src="{{ route('sop.evidence.show', $vid->id) }}">
                                </video>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="space-y-4">
                @foreach($requiredAreas as $areaKey => $areaLabel)
                    @php
                        $bList = $beforeEv->where('area_key', $areaKey);
                        $aList = $afterEv->where('area_key', $areaKey);
                    @endphp
                    <div class="border border-ocean-100 rounded-2xl p-4 sm:p-5 bg-ocean-50/30 space-y-3">
                        <h3 class="font-display text-lg font-bold text-ocean-900">{{ $areaLabel }}</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Kondisi Awal (Before)</span>
                                @if($bList->isEmpty())
                                    <div class="h-36 rounded-xl bg-white border border-dashed border-ocean-200 flex items-center justify-center text-xs text-ink-subtle">Belum ada foto Before</div>
                                @else
                                    <div class="grid grid-cols-2 gap-2">
                                        @foreach($bList as $ev)
                                            <div class="space-y-1">
                                                @if($ev->isPurged())
                                                    <div class="h-36 rounded-xl bg-ocean-50 flex items-center justify-center text-[11px] text-ink-subtle text-center p-2">Dihapus otomatis (30 hari)</div>
                                                @else
                                                    <a href="{{ route('sop.evidence.show', $ev->id) }}" target="_blank">
                                                        <img src="{{ route('sop.evidence.show', $ev->id) }}" alt="Before {{ $areaLabel }}" class="w-full h-36 object-cover rounded-xl border border-ocean-200">
                                                    </a>
                                                @endif
                                                <span class="block text-[11px] text-ink-subtle tabular-nums">{{ $ev->captured_at->format('H:i') }} WIB</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="space-y-2">
                                <span class="text-xs font-bold uppercase tracking-wider text-sage-800">Kondisi Akhir (After)</span>
                                @if($aList->isEmpty())
                                    <div class="h-36 rounded-xl bg-white border border-dashed border-ocean-200 flex items-center justify-center text-xs text-ink-subtle">Belum ada foto After</div>
                                @else
                                    <div class="grid grid-cols-2 gap-2">
                                        @foreach($aList as $ev)
                                            <div class="space-y-1">
                                                @if($ev->isPurged())
                                                    <div class="h-36 rounded-xl bg-ocean-50 flex items-center justify-center text-[11px] text-ink-subtle text-center p-2">Dihapus otomatis (30 hari)</div>
                                                @else
                                                    <a href="{{ route('sop.evidence.show', $ev->id) }}" target="_blank">
                                                        <img src="{{ route('sop.evidence.show', $ev->id) }}" alt="After {{ $areaLabel }}" class="w-full h-36 object-cover rounded-xl border border-sage-200">
                                                    </a>
                                                @endif
                                                <span class="block text-[11px] text-ink-subtle tabular-nums">{{ $ev->captured_at->format('H:i') }} WIB</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($valuablesEv->isNotEmpty())
                <div class="border border-amber-200 bg-amber-50/50 rounded-2xl p-4 space-y-2">
                    <h3 class="font-display text-base font-bold text-amber-900">Dokumentasi Awal Barang Berharga (Atas Izin Anda)</h3>
                    <div class="flex flex-wrap gap-3">
                        @foreach($valuablesEv as $ev)
                            @if(!$ev->isPurged())
                                <a href="{{ route('sop.evidence.show', $ev->id) }}" target="_blank">
                                    <img src="{{ route('sop.evidence.show', $ev->id) }}" alt="Barang Berharga" class="w-32 h-32 object-cover rounded-xl border border-amber-300">
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- DAFTAR CHECKLIST & RIWAYAT RE-WORK -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-3xl p-6 border-2 border-ocean-100 shadow-soft space-y-4">
                <h2 class="font-display text-xl font-bold text-ocean-900">Checklist SOP &amp; Permintaan Khusus</h2>
                <ul class="space-y-2.5 text-sm">
                    @foreach($session->checklistItems as $item)
                        <li class="flex items-start gap-3 p-3 rounded-xl {{ $item->is_checked ? 'bg-sage-50/60 border border-sage-200' : 'bg-ocean-50/40 border border-ocean-100' }}">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5 {{ $item->is_checked ? 'bg-sage-600 text-white' : 'bg-ocean-200 text-ocean-800' }}">
                                {{ $item->is_checked ? '✓' : '·' }}
                            </span>
                            <div class="min-w-0">
                                @if($item->is_custom_request)
                                    <span class="text-[10px] font-bold uppercase bg-amber-100 text-amber-900 px-2 py-0.5 rounded-full">Permintaan Khusus</span>
                                @endif
                                <p class="font-medium text-ocean-900">{{ $item->title }}</p>
                                @if($item->checked_at)
                                    <span class="text-[11px] text-ink-subtle tabular-nums">Dicentang {{ $item->checked_at->format('H:i') }} WIB</span>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white rounded-3xl p-6 border-2 border-ocean-100 shadow-soft space-y-4">
                <h2 class="font-display text-xl font-bold text-ocean-900">Riwayat Perbaikan (Re-work)</h2>
                @forelse($session->reworkRequests as $rw)
                    <div class="p-4 rounded-2xl border {{ $rw->status === 'open' ? 'border-rose-200 bg-rose-50/50' : 'border-sage-200 bg-sage-50/40' }} space-y-2 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase {{ $rw->status === 'open' ? 'text-rose-700' : 'text-sage-700' }}">
                                {{ $rw->status === 'open' ? 'Menunggu Perbaikan ART' : 'Sudah Diperbaiki' }}
                            </span>
                            <span class="text-xs text-ink-subtle">{{ $rw->created_at->format('d/m H:i') }}</span>
                        </div>
                        <p class="font-semibold text-ocean-900">“{{ $rw->complaint_note }}”</p>
                        @if($rw->resolutionEvidence && !$rw->resolutionEvidence->isPurged())
                            <a href="{{ route('sop.evidence.show', $rw->resolutionEvidence->id) }}" target="_blank" class="inline-block">
                                <img src="{{ route('sop.evidence.show', $rw->resolutionEvidence->id) }}" alt="Bukti Perbaikan" class="w-28 h-24 object-cover rounded-xl border border-sage-300 mt-1">
                            </a>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-ink-muted bg-ocean-50/40 border border-dashed border-ocean-200 rounded-2xl p-6 text-center">
                        Tidak ada keluhan perbaikan untuk sesi ini.
                    </p>
                @endforelse
            </div>
        </div>
    @endif

</div>
@endsection
