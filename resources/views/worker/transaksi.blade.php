@extends('layouts.app')

@section('title', 'Daftar Transaksi Mitra ART — MyBantu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-8">

    <!-- PAGE HEADER (OCEAN BLUE BANNER) -->
    <div class="ocean-banner rounded-3xl p-7 sm:p-9 text-white shadow-card flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            @if(!empty($worker->foto_path))
                <img src="{{ asset('storage/' . $worker->foto_path) }}"
                     alt="{{ $worker->fullname }}"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                     class="w-16 h-16 rounded-2xl object-cover border-2 border-white/40 shadow-soft flex-shrink-0">
                <span style="display:none" class="w-16 h-16 rounded-2xl bg-white/20 border-2 border-white/30 text-white font-display font-bold text-2xl items-center justify-center flex-shrink-0">
                    {{ strtoupper(substr($worker->fullname, 0, 1)) }}
                </span>
            @else
                <span class="w-16 h-16 rounded-2xl bg-white/20 border-2 border-white/30 text-white font-display font-bold text-2xl flex items-center justify-center flex-shrink-0">
                    {{ strtoupper(substr($worker->fullname, 0, 1)) }}
                </span>
            @endif

            <div class="space-y-1">
                <span class="inline-block bg-white/15 border border-white/25 text-white text-xs font-semibold px-3 py-1 rounded-full">
                    Dashboard Mitra ART
                </span>
                <h1 class="font-display text-2xl sm:text-4xl font-bold text-white leading-tight">
                    Halo, {{ $worker->fullname }}
                </h1>
                <p class="text-sm sm:text-base text-ocean-100">
                    Kelola pesanan masuk, konfirmasi jadwal kerja, dan pantau pencairan upah Anda.
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 flex-shrink-0">
            <a href="{{ route('worker.onboarding') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold {{ $worker->sop_onboarding_passed ? 'text-white bg-white/15 hover:bg-white/25 border border-white/30' : 'text-amber-950 bg-amber-300 hover:bg-amber-400' }} px-5 py-3 rounded-full shadow-soft transition-colors">
                <span>{{ $worker->sop_onboarding_passed ? '✓ SOP & Kode Etik' : 'Wajib: Onboarding SOP' }}</span>
            </a>
            <a href="{{ route('worker.pendapatan') }}"
               class="inline-flex items-center gap-2 text-[15px] font-semibold text-ocean-800 bg-white hover:bg-ocean-50 px-5 py-3 rounded-full shadow-soft transition-colors">
                <svg class="w-5 h-5 text-ocean-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Rekap Pendapatan</span>
            </a>
        </div>
    </div>

    @if(!$worker->sop_onboarding_passed)
        <div class="bg-amber-50 border-2 border-amber-300 rounded-3xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-soft">
            <div class="space-y-1">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Syarat Menerima Pesanan</span>
                <h2 class="font-display text-lg sm:text-xl font-bold text-ocean-900">Selesaikan Onboarding SOP &amp; Tanda Tangan Kode Etik</h2>
                <p class="text-sm text-ink-muted">Jawab 5 soal kuis singkat SOP &amp; tandatangani Kode Etik digital agar Anda bisa menerima pesanan Majikan dan meningkatkan Level ART.</p>
            </div>
            <a href="{{ route('worker.onboarding') }}"
               class="bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm px-5 py-3 rounded-2xl shadow-xs flex-shrink-0 text-center">
                Mulai Onboarding SOP &rarr;
            </a>
        </div>
    @endif

    <!-- 4 KARTU RINGKASAN CEPAT MITRA -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white rounded-3xl p-5 sm:p-6 border-2 border-ocean-100 shadow-soft space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-700">Perlu Konfirmasi</span>
                <span class="w-9 h-9 rounded-2xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <p class="font-display text-3xl font-bold text-ocean-900 tabular-nums">{{ $stats['konfirmasi_seller'] ?? 0 }}</p>
            <p class="text-xs text-ink-subtle">Pesanan menunggu jawaban Anda</p>
        </div>

        <div class="bg-white rounded-3xl p-5 sm:p-6 border-2 border-ocean-100 shadow-soft space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-ocean-700">Sedang Bertugas</span>
                <span class="w-9 h-9 rounded-2xl bg-ocean-50 border border-ocean-200 text-ocean-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                </span>
            </div>
            <p class="font-display text-3xl font-bold text-ocean-900 tabular-nums">{{ ($stats['menunggu_jasa'] ?? 0) + ($stats['sedang_dikerjakan'] ?? 0) }}</p>
            <p class="text-xs text-ink-subtle">Jadwal siap jalan &amp; sedang kerja</p>
        </div>

        <div class="bg-white rounded-3xl p-5 sm:p-6 border-2 border-ocean-100 shadow-soft space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-sage-700">Selesai &amp; Cair</span>
                <span class="w-9 h-9 rounded-2xl bg-sage-50 border border-sage-200 text-sage-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </span>
            </div>
            <p class="font-display text-3xl font-bold text-ocean-900 tabular-nums">{{ ($stats['jasa_selesai'] ?? 0) + ($stats['dana_terkirim'] ?? 0) }}</p>
            <p class="text-xs text-ink-subtle">Pekerjaan tuntas &amp; upah dibayarkan</p>
        </div>

        <div class="bg-white rounded-3xl p-5 sm:p-6 border-2 border-ocean-100 shadow-soft space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-ocean-700">Total Pesanan</span>
                <span class="w-9 h-9 rounded-2xl bg-ocean-100 text-ocean-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </span>
            </div>
            <p class="font-display text-3xl font-bold text-ocean-900 tabular-nums">{{ $stats['total'] ?? 0 }}</p>
            <p class="text-xs text-ink-subtle">Seluruh riwayat penugasan Anda</p>
        </div>
    </div>

    <!-- SECTION: PESANAN PRIORITAS YANG PERLU DITINDAKLANJUTI -->
    @if(isset($suggestedTransactions) && $suggestedTransactions->isNotEmpty())
        <div class="ocean-banner rounded-3xl p-6 sm:p-8 text-white shadow-card space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="space-y-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-ocean-100">Tindakan Prioritas</span>
                    <h2 class="font-display text-2xl font-bold text-white">Pesanan yang Perlu Segera Ditindaklanjuti</h2>
                </div>
                <span class="text-sm font-semibold text-ocean-900 bg-white px-4 py-1.5 rounded-full self-start sm:self-center shadow-soft tabular-nums">
                    {{ $suggestedTransactions->count() }} Pesanan Prioritas
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($suggestedTransactions as $st)
                    @php
                        $cleanHp = preg_replace('/[^0-9]/', '', $st->no_hp ?? '');
                        if (str_starts_with($cleanHp, '0')) {
                            $cleanHp = '62' . substr($cleanHp, 1);
                        }
                    @endphp
                    <div class="bg-white rounded-2xl p-5 text-ocean-900 shadow-soft space-y-4 flex flex-col justify-between">
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-mono font-bold text-ocean-700">#{{ $st->id_transaksi }}</span>
                                @if($st->konfirmasi === 'No')
                                    @if(!empty($st->is_past_due))
                                        <span class="bg-rose-100 text-rose-800 border border-rose-200 font-semibold px-2.5 py-0.5 rounded-full">Tanggal Lewat</span>
                                    @else
                                        <span class="bg-amber-100 text-amber-800 border border-amber-200 font-semibold px-2.5 py-0.5 rounded-full">Perlu Konfirmasi</span>
                                    @endif
                                @else
                                    <span class="bg-ocean-100 text-ocean-800 border border-ocean-200 font-semibold px-2.5 py-0.5 rounded-full">Siap Mulai</span>
                                @endif
                            </div>

                            <div class="space-y-1 text-sm">
                                <p class="font-display font-bold text-lg text-ocean-900">{{ $st->user->name ?? 'Majikan' }}</p>
                                <p class="text-ink-muted text-xs">{{ $st->kabupaten ?? $st->user->kabupaten ?? 'Lokasi Majikan' }}, {{ $st->provinsi ?? $st->user->provinsi ?? '' }}</p>
                                <p class="text-ink-subtle text-xs line-clamp-1" title="{{ $st->alamat_pemesan ?? $st->user->alamat_lengkap }}">
                                    {{ $st->alamat_pemesan ?? $st->user->alamat_lengkap ?? 'Alamat tertera di detail' }}
                                </p>
                                <p class="text-ocean-700 text-xs font-semibold pt-1">
                                    {{ Carbon\Carbon::parse($st->date_from ?? $st->mulai_bekerja)->format('d M') }} – {{ Carbon\Carbon::parse($st->date_to ?? $st->selesai_bekerja)->format('d M Y') }} ({{ $st->tipe_pekerjaan }})
                                </p>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-ocean-100 flex items-center gap-2">
                            @if(!empty($cleanHp))
                                <a href="https://wa.me/{{ $cleanHp }}?text=Halo%20{{ urlencode($st->user->name ?? 'Majikan') }},%20saya%20{{ urlencode($worker->fullname) }}%20mitra%20ART%20MyBantu%20terkait%20pesanan%20%23{{ $st->id_transaksi }}"
                                   target="_blank"
                                   class="bg-sage-600 hover:bg-sage-700 text-white font-semibold px-3 py-2 rounded-xl text-xs transition-colors"
                                   title="Hubungi Majikan via WhatsApp">
                                    WhatsApp
                                </a>
                            @endif

                            @if($st->konfirmasi === 'No')
                                <div class="flex items-center gap-1.5 flex-1">
                                    @if(!empty($st->is_past_due))
                                        <form action="{{ route('worker.transaksi.status', $st->id_transaksi) }}" method="POST" onsubmit="return confirm('Tanggal mulai pesanan sudah melewati tanggal sekarang. Batalkan pesanan ini (Tidak)? Dana akan di-refund ke saldo majikan.')" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="action" value="konfirmasi_tidak">
                                            <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2 px-3 rounded-xl text-xs transition-colors">
                                                Batalkan (Lewat)
                                            </button>
                                        </form>
                                    @elseif(!empty($st->conflict_data))
                                        <button type="button"
                                                onclick="openConflictModal('{{ $st->id_transaksi }}', '{{ $st->conflict_data['conflict_id'] }}', '{{ $st->conflict_data['conflict_periode'] }}', '{{ $st->conflict_data['current_periode'] }}')"
                                                class="flex-1 bg-amber-100 hover:bg-amber-200 text-amber-900 font-semibold py-2 px-2 rounded-xl text-xs transition-colors">
                                            Bentrok
                                        </button>
                                        <form action="{{ route('worker.transaksi.status', $st->id_transaksi) }}" method="POST" onsubmit="return confirm('Jadwal bentrok dengan order #{{ $st->conflict_data['conflict_id'] }}. Batalkan pesanan ini? Dana majikan akan di-refund ke saldo.')" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="action" value="konfirmasi_tidak">
                                            <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2 px-2 rounded-xl text-xs transition-colors">
                                                Batalkan
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('worker.transaksi.status', $st->id_transaksi) }}" method="POST" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="action" value="konfirmasi_iya">
                                            <button type="submit" class="w-full bg-sage-600 hover:bg-sage-700 text-white font-semibold py-2 px-2.5 rounded-xl text-xs transition-colors">
                                                Terima
                                            </button>
                                        </form>
                                        <form action="{{ route('worker.transaksi.status', $st->id_transaksi) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak pesanan ini?')" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="action" value="konfirmasi_tidak">
                                            <button type="submit" class="w-full bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-semibold py-2 px-2.5 rounded-xl text-xs transition-colors">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @elseif(empty($st->status_bekerja) || $st->status_bekerja === 'Menunggu')
                                <form action="{{ route('worker.transaksi.status', $st->id_transaksi) }}" method="POST" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="action" value="mulai_kerja">
                                    <button type="submit" class="w-full bg-ocean-600 hover:bg-ocean-700 text-white font-semibold py-2 px-3 rounded-xl text-xs transition-colors">
                                        Mulai Bertugas
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- FILTER ALUR KERJA (SERAGAM BIRU TENANG, TANPA UNGU & ISTILAH SELLER) -->
    <div class="bg-white rounded-3xl p-5 sm:p-6 border-2 border-ocean-100 shadow-soft space-y-3">
        <span class="text-xs font-semibold text-ocean-700 uppercase tracking-wider block">Filter Status Penugasan</span>
        <div class="flex flex-wrap gap-2 text-sm font-medium">
            <a href="{{ route('worker.transaksi') }}"
               class="px-4 py-2 rounded-full transition-colors border {{ empty($statusFilter) ? 'bg-ocean-600 text-white border-ocean-600 shadow-soft font-semibold' : 'bg-ocean-50/70 text-ocean-900 border-ocean-200 hover:bg-ocean-100' }}">
                Semua Pesanan ({{ $stats['total'] ?? 0 }})
            </a>

            <a href="{{ route('worker.transaksi', ['status' => 'konfirmasi_seller']) }}"
               class="px-4 py-2 rounded-full transition-colors border inline-flex items-center gap-2 {{ $statusFilter === 'konfirmasi_seller' ? 'bg-ocean-600 text-white border-ocean-600 shadow-soft font-semibold' : 'bg-ocean-50/70 text-ocean-900 border-ocean-200 hover:bg-ocean-100' }}">
                <span>Perlu Konfirmasi</span>
                @if(($stats['konfirmasi_seller'] ?? 0) > 0)
                    <span class="text-xs px-2 py-0.5 rounded-full tabular-nums {{ $statusFilter === 'konfirmasi_seller' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800 font-semibold' }}">{{ $stats['konfirmasi_seller'] }}</span>
                @endif
            </a>

            <a href="{{ route('worker.transaksi', ['status' => 'menunggu_jasa']) }}"
               class="px-4 py-2 rounded-full transition-colors border inline-flex items-center gap-2 {{ $statusFilter === 'menunggu_jasa' ? 'bg-ocean-600 text-white border-ocean-600 shadow-soft font-semibold' : 'bg-ocean-50/70 text-ocean-900 border-ocean-200 hover:bg-ocean-100' }}">
                <span>Menunggu Jadwal</span>
                @if(($stats['menunggu_jasa'] ?? 0) > 0)
                    <span class="text-xs px-2 py-0.5 rounded-full tabular-nums {{ $statusFilter === 'menunggu_jasa' ? 'bg-white/20 text-white' : 'bg-white text-ocean-700 font-semibold' }}">{{ $stats['menunggu_jasa'] }}</span>
                @endif
            </a>

            <a href="{{ route('worker.transaksi', ['status' => 'sedang_dikerjakan']) }}"
               class="px-4 py-2 rounded-full transition-colors border inline-flex items-center gap-2 {{ $statusFilter === 'sedang_dikerjakan' ? 'bg-ocean-600 text-white border-ocean-600 shadow-soft font-semibold' : 'bg-ocean-50/70 text-ocean-900 border-ocean-200 hover:bg-ocean-100' }}">
                <span>Sedang Bekerja</span>
                @if(($stats['sedang_dikerjakan'] ?? 0) > 0)
                    <span class="text-xs px-2 py-0.5 rounded-full tabular-nums {{ $statusFilter === 'sedang_dikerjakan' ? 'bg-white/20 text-white' : 'bg-white text-ocean-700 font-semibold' }}">{{ $stats['sedang_dikerjakan'] }}</span>
                @endif
            </a>

            <a href="{{ route('worker.transaksi', ['status' => 'jasa_selesai']) }}"
               class="px-4 py-2 rounded-full transition-colors border inline-flex items-center gap-2 {{ $statusFilter === 'jasa_selesai' ? 'bg-ocean-600 text-white border-ocean-600 shadow-soft font-semibold' : 'bg-ocean-50/70 text-ocean-900 border-ocean-200 hover:bg-ocean-100' }}">
                <span>Pekerjaan Selesai</span>
                @if(($stats['jasa_selesai'] ?? 0) > 0)
                    <span class="text-xs px-2 py-0.5 rounded-full tabular-nums {{ $statusFilter === 'jasa_selesai' ? 'bg-white/20 text-white' : 'bg-white text-ocean-700 font-semibold' }}">{{ $stats['jasa_selesai'] }}</span>
                @endif
            </a>

            <a href="{{ route('worker.transaksi', ['status' => 'dana_terkirim']) }}"
               class="px-4 py-2 rounded-full transition-colors border inline-flex items-center gap-2 {{ $statusFilter === 'dana_terkirim' ? 'bg-sage-600 text-white border-sage-600 shadow-soft font-semibold' : 'bg-ocean-50/70 text-ocean-900 border-ocean-200 hover:bg-ocean-100' }}">
                <span>Upah Sudah Dibayarkan</span>
                @if(($stats['dana_terkirim'] ?? 0) > 0)
                    <span class="text-xs px-2 py-0.5 rounded-full tabular-nums {{ $statusFilter === 'dana_terkirim' ? 'bg-white/20 text-white' : 'bg-sage-100 text-sage-800 font-semibold' }}">{{ $stats['dana_terkirim'] }}</span>
                @endif
            </a>

            <a href="{{ route('worker.transaksi', ['status' => 'ditolak']) }}"
               class="px-4 py-2 rounded-full transition-colors border inline-flex items-center gap-2 {{ $statusFilter === 'ditolak' ? 'bg-rose-600 text-white border-rose-600 shadow-soft font-semibold' : 'bg-ocean-50/70 text-ocean-900 border-ocean-200 hover:bg-ocean-100' }}">
                <span>Dibatalkan</span>
                @if(($stats['ditolak'] ?? 0) > 0)
                    <span class="text-xs px-2 py-0.5 rounded-full tabular-nums {{ $statusFilter === 'ditolak' ? 'bg-white/20 text-white' : 'bg-rose-100 text-rose-800 font-semibold' }}">{{ $stats['ditolak'] }}</span>
                @endif
            </a>
        </div>
    </div>

    <!-- TABEL TRANSAKSI MITRA -->
    <div class="bg-white rounded-3xl border-2 border-ocean-100 shadow-soft overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-ocean-50/80 text-ocean-900 font-semibold uppercase tracking-wider text-xs border-b border-ocean-100">
                    <tr>
                        <th class="px-5 py-4">ID &amp; Tanggal</th>
                        <th class="px-5 py-4">Pemesan (Majikan)</th>
                        <th class="px-5 py-4">Lokasi Penugasan</th>
                        <th class="px-5 py-4">Layanan &amp; Durasi</th>
                        <th class="px-5 py-4">Periode Kerja</th>
                        <th class="px-5 py-4 text-center">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ocean-100/80 text-ocean-900">
                    @forelse($transactions as $trx)
                        @php
                            $cleanHp = preg_replace('/[^0-9]/', '', $trx->no_hp ?? '');
                            if (str_starts_with($cleanHp, '0')) {
                                $cleanHp = '62' . substr($cleanHp, 1);
                            }
                        @endphp
                        <tr class="hover:bg-ocean-50/40 transition-colors">
                            <td class="px-5 py-4">
                                <span class="font-mono font-bold text-ocean-900 block">#{{ $trx->id_transaksi }}</span>
                                <span class="text-xs text-ink-subtle block">{{ Carbon\Carbon::parse($trx->created_at)->format('d M Y, H:i') }}</span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 rounded-full bg-ocean-100 text-ocean-700 flex items-center justify-center font-semibold text-sm flex-shrink-0">
                                        {{ strtoupper(substr($trx->user->name ?? 'M', 0, 1)) }}
                                    </span>
                                    <div>
                                        <span class="font-semibold text-ocean-900 block">{{ $trx->user->name ?? '-' }}</span>
                                        @if(!empty($trx->no_hp))
                                            <a href="https://wa.me/{{ $cleanHp }}" target="_blank" class="text-xs text-sage-700 hover:text-sage-800 font-medium">
                                                WA: {{ $trx->no_hp }}
                                            </a>
                                        @else
                                            <span class="text-xs text-ink-subtle">{{ $trx->user->phone_number ?? '-' }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4 max-w-xs truncate" title="{{ $trx->alamat_pemesan ?? $trx->user->alamat_lengkap }}">
                                <span class="font-medium text-ocean-900 block truncate">{{ $trx->kabupaten ?? $trx->user->kabupaten ?? '-' }}, {{ $trx->provinsi ?? $trx->user->provinsi ?? '' }}</span>
                                <span class="text-xs text-ink-subtle block truncate">{{ $trx->alamat_pemesan ?? $trx->user->alamat_lengkap ?? '-' }}</span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-semibold text-ocean-900 block">{{ $trx->tipe_pekerjaan }}</span>
                                <span class="text-xs text-ink-subtle">{{ $trx->jumlah_qty }} {{ stripos($trx->tipe_pekerjaan, 'mingguan') !== false ? 'Minggu' : 'Hari' }}</span>
                            </td>

                            <td class="px-5 py-4 tabular-nums">
                                <span class="font-semibold text-ocean-900 block">
                                    {{ Carbon\Carbon::parse($trx->date_from ?? $trx->mulai_bekerja)->format('d/m/Y') }}
                                </span>
                                <span class="text-xs text-ink-subtle">
                                    s/d {{ Carbon\Carbon::parse($trx->date_to ?? $trx->selesai_bekerja)->format('d/m/Y') }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center">
                                @if($trx->konfirmasi === 'Rejected' || $trx->status_bekerja === 'Ditolak' || $trx->status_bekerja === 'Dibatalkan' || !empty($trx->alasan_cancel))
                                    <div class="flex flex-col items-center gap-1">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            Dibatalkan / Ditolak
                                        </span>
                                        @if(!empty($trx->alasan_cancel))
                                            <span class="text-[11px] text-ink-subtle max-w-xs text-center whitespace-normal">{{ $trx->alasan_cancel }}</span>
                                        @endif
                                    </div>
                                @elseif($trx->status_pembayaran === 'Belum Bayar')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-mist-100 text-ink-muted">
                                        Menunggu Pembayaran
                                    </span>
                                @elseif($trx->konfirmasi === 'No')
                                    @if(!empty($trx->is_past_due))
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">
                                            Tanggal Lewat · Wajib Batal
                                        </span>
                                    @elseif(!empty($trx->conflict_data))
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">
                                            Jadwal Bentrok (#{{ $trx->conflict_data['conflict_id'] }})
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                            Menunggu Konfirmasi
                                        </span>
                                    @endif
                                @elseif(empty($trx->status_bekerja) || $trx->status_bekerja === 'Menunggu')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-ocean-50 text-ocean-800 border border-ocean-200">
                                        Menunggu Jadwal Kerja
                                    </span>
                                @elseif($trx->status_bekerja === 'Revisi SOP')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">
                                        Perlu Perbaikan (Re-work)
                                    </span>
                                @elseif($trx->status_bekerja === 'Menunggu Konfirmasi' || $trx->status_selesai === 'Menunggu Konfirmasi')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-900 border border-amber-200">
                                        Menunggu Konfirmasi Majikan
                                    </span>
                                @elseif($trx->status_bekerja === 'Proses' && ($trx->status_selesai !== 'Selesai'))
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-ocean-100 text-ocean-900 border border-ocean-300">
                                        Sedang Bekerja
                                    </span>
                                @elseif($trx->status_selesai === 'Selesai' && $trx->status_dana_terkirim !== 'Terkirim')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-ocean-600 text-white">
                                        Pekerjaan Selesai · Siap Dibayarkan
                                    </span>
                                @elseif($trx->status_dana_terkirim === 'Terkirim')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-sage-50 text-sage-800 border border-sage-200">
                                        Upah Sudah Dibayarkan
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-center">
                                @if($trx->konfirmasi === 'Rejected' || $trx->status_bekerja === 'Ditolak' || $trx->status_bekerja === 'Dibatalkan' || !empty($trx->alasan_cancel))
                                    <span class="inline-flex items-center text-xs font-semibold text-rose-700 bg-rose-50 border border-rose-200 px-3 py-1 rounded-full">
                                        Dibatalkan
                                    </span>
                                @elseif($trx->status_pembayaran === 'Sudah Bayar')
                                    @if($trx->konfirmasi === 'No')
                                        @if(!empty($trx->is_past_due))
                                            <form action="{{ route('worker.transaksi.status', $trx->id_transaksi) }}" method="POST" onsubmit="return confirm('Tanggal mulai pesanan sudah lewat. Batalkan pesanan ini? Dana akan dikembalikan ke saldo majikan.')">
                                                @csrf
                                                <input type="hidden" name="action" value="konfirmasi_tidak">
                                                <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold px-3.5 py-2 rounded-full text-xs transition-colors">
                                                    Batalkan Pesanan
                                                </button>
                                            </form>
                                        @elseif(!empty($trx->conflict_data))
                                            <div class="flex items-center justify-center gap-1.5">
                                                <button type="button"
                                                        onclick="openConflictModal('{{ $trx->id_transaksi }}', '{{ $trx->conflict_data['conflict_id'] }}', '{{ $trx->conflict_data['conflict_periode'] }}', '{{ $trx->conflict_data['current_periode'] }}')"
                                                        class="bg-amber-100 hover:bg-amber-200 text-amber-900 font-semibold px-3 py-1.5 rounded-full text-xs transition-colors">
                                                    Info Bentrok
                                                </button>
                                                <form action="{{ route('worker.transaksi.status', $trx->id_transaksi) }}" method="POST" onsubmit="return confirm('Jadwal bentrok dengan order #{{ $trx->conflict_data['conflict_id'] }}. Batalkan pesanan ini?')">
                                                    @csrf
                                                    <input type="hidden" name="action" value="konfirmasi_tidak">
                                                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold px-3 py-1.5 rounded-full text-xs transition-colors">
                                                        Batalkan
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <div class="flex items-center justify-center gap-1.5">
                                                <form action="{{ route('worker.transaksi.status', $trx->id_transaksi) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="action" value="konfirmasi_iya">
                                                    <button type="submit" class="bg-sage-600 hover:bg-sage-700 text-white font-semibold px-3.5 py-1.5 rounded-full text-xs transition-colors">
                                                        Terima
                                                    </button>
                                                </form>
                                                <form action="{{ route('worker.transaksi.status', $trx->id_transaksi) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak pesanan #{{ $trx->id_transaksi }}?')">
                                                    @csrf
                                                    <input type="hidden" name="action" value="konfirmasi_tidak">
                                                    <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-semibold px-3.5 py-1.5 rounded-full text-xs transition-colors">
                                                        Tolak
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    @elseif(empty($trx->status_bekerja) || $trx->status_bekerja === 'Menunggu')
                                        <a href="{{ route('worker.sop.wizard', ['idTransaksi' => $trx->id_transaksi, 'step' => 1]) }}"
                                           class="inline-flex items-center bg-ocean-600 hover:bg-ocean-700 text-white font-semibold px-4 py-2 rounded-full text-xs transition-colors">
                                            Panduan SOP &amp; Check-in
                                        </a>
                                    @elseif($trx->status_bekerja === 'Revisi SOP')
                                        <a href="{{ route('worker.sop.wizard', $trx->id_transaksi) }}"
                                           class="inline-flex items-center bg-rose-600 hover:bg-rose-700 text-white font-semibold px-4 py-2 rounded-full text-xs transition-colors">
                                            Perbaiki Item (Re-work)
                                        </a>
                                    @elseif($trx->status_bekerja === 'Menunggu Konfirmasi' || $trx->status_selesai === 'Menunggu Konfirmasi')
                                        <a href="{{ route('worker.sop.wizard', $trx->id_transaksi) }}"
                                           class="inline-flex items-center bg-amber-100 hover:bg-amber-200 text-amber-900 font-semibold px-4 py-2 rounded-full text-xs transition-colors">
                                            Lihat Laporan Terkirim
                                        </a>
                                    @elseif($trx->status_bekerja === 'Proses' && ($trx->status_selesai !== 'Selesai'))
                                        <a href="{{ route('worker.sop.wizard', $trx->id_transaksi) }}"
                                           class="inline-flex items-center bg-ocean-700 hover:bg-ocean-800 text-white font-semibold px-4 py-2 rounded-full text-xs transition-colors">
                                            Lanjutkan SOP &amp; Check-out
                                        </a>
                                    @elseif($trx->status_selesai === 'Selesai' && $trx->status_dana_terkirim !== 'Terkirim')
                                        @php
                                            $priceRow = $trx->worker && $trx->worker->prices ? $trx->worker->prices->filter(fn($p) => stripos($p->tipe_pekerjaan, trim($trx->tipe_pekerjaan)) !== false)->first() : null;
                                            $satuan = $priceRow ? $priceRow->harga : ($trx->tipe_pekerjaan === 'Mingguan' ? 750000 : 120000);
                                            $totalGross = $satuan * ($trx->jumlah_qty ?? 1);
                                            $fee15 = round($totalGross * 0.15);
                                            $net85 = $totalGross - $fee15;
                                        @endphp
                                        <button type="button"
                                                onclick="openCairkanModal('{{ $trx->id_transaksi }}', {{ $totalGross }}, {{ $fee15 }}, {{ $net85 }})"
                                                class="bg-sage-600 hover:bg-sage-700 text-white font-semibold px-4 py-2 rounded-full text-xs transition-colors shadow-soft">
                                            Cairkan Upah
                                        </button>
                                    @else
                                        @php
                                            $priceRow = $trx->worker && $trx->worker->prices ? $trx->worker->prices->filter(fn($p) => stripos($p->tipe_pekerjaan, trim($trx->tipe_pekerjaan)) !== false)->first() : null;
                                            $satuan = $priceRow ? $priceRow->harga : ($trx->tipe_pekerjaan === 'Mingguan' ? 750000 : 120000);
                                            $totalGross = $satuan * ($trx->jumlah_qty ?? 1);
                                            $netCair = $trx->nominal_cair > 0 ? $trx->nominal_cair : ($totalGross * 0.85);
                                        @endphp
                                        <div class="flex flex-col items-center">
                                            <span class="inline-flex text-xs font-semibold text-sage-800 bg-sage-50 border border-sage-200 px-3 py-1 rounded-full tabular-nums">
                                                Cair: Rp {{ number_format($netCair, 0, ',', '.') }}
                                            </span>
                                            @if(!empty($trx->bank_tujuan))
                                                <span class="text-[11px] text-ink-subtle mt-1">{{ $trx->bank_tujuan }} · {{ $trx->no_rekening }}</span>
                                            @endif
                                        </div>
                                    @endif
                                @else
                                    <span class="text-xs text-ink-subtle">Menunggu Majikan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center space-y-3">
                                <div class="w-14 h-14 rounded-2xl bg-ocean-50 border border-ocean-200 text-ocean-600 flex items-center justify-center mx-auto">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                                <div class="space-y-1">
                                    <p class="font-display text-lg font-bold text-ocean-900">Belum Ada Pesanan di Kategori Ini</p>
                                    <p class="text-sm text-ink-muted">Pastikan profil dan tarif harian/mingguan Anda sudah lengkap agar mudah ditemukan keluarga di Jabodetabek.</p>
                                </div>
                                <div class="pt-1">
                                    <a href="{{ route('worker.profile') }}"
                                       class="inline-flex items-center justify-center bg-ocean-600 hover:bg-ocean-700 text-white font-semibold text-sm px-5 py-2.5 rounded-full transition-colors">
                                        Perbarui Profil &amp; Tarif
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL POPUP PENCAIRAN DANA OLEH MITRA -->
<div id="cairkanModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-ocean-950/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-7 sm:p-8 shadow-2xl border-2 border-ocean-200 space-y-6 relative">
        <div class="flex items-start justify-between border-b border-ocean-100 pb-4">
            <div>
                <span class="text-xs font-semibold text-sage-700 uppercase tracking-wider block">Pencairan Hasil Penugasan</span>
                <h3 class="font-display text-2xl font-bold text-ocean-900 mt-0.5">Klaim Pembayaran Upah</h3>
                <p class="text-xs text-ink-subtle font-mono mt-0.5" id="cairkanTrxId">ID Transaksi: -</p>
            </div>
            <button type="button" onclick="closeCairkanModal()" class="text-ink-subtle hover:text-ocean-900 p-2 rounded-xl hover:bg-ocean-50 transition-colors" aria-label="Tutup">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="p-4 bg-ocean-50/70 rounded-2xl border border-ocean-200 space-y-2.5 text-sm tabular-nums">
            <div class="flex justify-between text-ink-muted">
                <span>Total Nilai Jasa Transaksi</span>
                <span class="font-semibold text-ocean-900" id="cairkanGrossDisplay">Rp 0</span>
            </div>
            <div class="flex justify-between text-rose-700">
                <span>Biaya Layanan Platform (15%)</span>
                <span class="font-semibold" id="cairkanFeeDisplay">- Rp 0</span>
            </div>
            <div class="pt-2.5 border-t border-ocean-200 flex justify-between items-baseline">
                <div>
                    <span class="text-sm font-semibold text-sage-800 block">Upah Bersih Diterima</span>
                    <span class="text-xs text-ink-subtle">85% dari total transaksi</span>
                </div>
                <span class="font-display text-2xl font-bold text-sage-700" id="cairkanNetDisplay">Rp 0</span>
            </div>
        </div>

        <form id="cairkanForm" action="" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="bank_tujuan" class="block text-sm font-medium text-ocean-900 mb-1.5">Bank / E-Wallet Tujuan</label>
                <select name="bank_tujuan" id="bank_tujuan" class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3 text-sm font-medium text-ocean-900" required>
                    <option value="">-- Pilih Bank / E-Wallet --</option>
                    <option value="BCA">Bank BCA</option>
                    <option value="Mandiri">Bank Mandiri</option>
                    <option value="BRI">Bank BRI</option>
                    <option value="BNI">Bank BNI</option>
                    <option value="BSI">Bank Syariah Indonesia (BSI)</option>
                    <option value="CIMB Niaga">Bank CIMB Niaga</option>
                    <option value="Permata">Bank Permata</option>
                    <option value="Danamon">Bank Danamon</option>
                    <option value="Seabank">SeaBank</option>
                    <option value="Bank Jago">Bank Jago</option>
                    <option value="DANA">DANA E-Wallet</option>
                    <option value="Gopay">GoPay E-Wallet</option>
                    <option value="OVO">OVO E-Wallet</option>
                </select>
            </div>

            <div>
                <label for="no_rekening" class="block text-sm font-medium text-ocean-900 mb-1.5">Nomor Rekening / No. E-Wallet</label>
                <input type="text" name="no_rekening" id="no_rekening" placeholder="Contoh: 8820192831 atau 0812xxxxxxxx" class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3 text-sm font-medium text-ocean-900" required>
            </div>

            <div>
                <label for="nama_rekening" class="block text-sm font-medium text-ocean-900 mb-1.5">Nama Pemilik Rekening</label>
                <input type="text" name="nama_rekening" id="nama_rekening" value="{{ $worker->fullname }}" placeholder="Nama lengkap pemilik rekening" class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3 text-sm font-medium text-ocean-900" required>
            </div>

            <div class="flex items-center gap-3 pt-3 border-t border-ocean-100">
                <button type="button" onclick="closeCairkanModal()" class="flex-1 bg-ocean-50 hover:bg-ocean-100 text-ocean-900 font-semibold py-3 px-4 rounded-full text-sm transition-colors">Batal</button>
                <button type="submit" class="flex-1 bg-sage-600 hover:bg-sage-700 text-white font-semibold py-3 px-4 rounded-full text-sm transition-colors shadow-soft">Konfirmasi Pencairan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL POPUP JADWAL BENTROK -->
<div id="conflictModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-ocean-950/65 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-7 shadow-2xl border-2 border-rose-200 space-y-5 relative">
        <div class="flex items-start gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <span class="text-xs font-semibold text-rose-700 uppercase tracking-wider block">Validasi Penugasan</span>
                <h3 class="font-display text-xl font-bold text-ocean-900 leading-snug">Jadwal Kerja Bentrok</h3>
                <p class="text-xs text-ink-subtle font-mono" id="conflictTargetTrx">Pesanan: -</p>
            </div>
        </div>

        <div class="bg-rose-50 rounded-2xl p-4 border border-rose-200 space-y-2.5 text-sm text-ocean-900">
            <div class="flex justify-between items-start gap-2">
                <span class="text-ink-muted">Jadwal Pesanan Ini:</span>
                <span class="font-semibold text-right" id="conflictCurPeriode">-</span>
            </div>
            <div class="pt-2 border-t border-rose-200 flex justify-between items-start gap-2">
                <span class="text-rose-800 font-semibold">Bentrok dengan Order:</span>
                <div class="text-right">
                    <span class="font-mono font-bold text-rose-800 block" id="conflictConfId">-</span>
                    <span class="text-xs text-ink-muted block" id="conflictConfPeriode">-</span>
                </div>
            </div>
            <p class="p-3 bg-white rounded-xl border border-rose-200 text-xs text-rose-800 leading-relaxed">
                Anda tidak dapat menerima pesanan ini karena tanggalnya bertabrakan dengan jadwal yang sudah disetujui. Silakan batalkan pesanan ini agar dana dikembalikan ke saldo majikan.
            </p>
        </div>

        <div class="space-y-2 pt-2 border-t border-ocean-100">
            <form id="conflictCancelForm" action="" method="POST">
                @csrf
                <input type="hidden" name="action" value="konfirmasi_tidak">
                <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-semibold text-sm py-3 px-4 rounded-full transition-colors">
                    Batalkan Pesanan Ini Sekarang
                </button>
            </form>
            <button type="button" onclick="closeConflictModal()" class="w-full text-center text-sm font-medium text-ink-muted hover:text-ocean-900 py-1.5 transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function openCairkanModal(trxId, gross, fee, net) {
        document.getElementById('cairkanTrxId').innerText = 'ID Transaksi: #' + trxId;
        document.getElementById('cairkanForm').action = '/worker/transaksi/' + trxId + '/cairkan';
        document.getElementById('cairkanGrossDisplay').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(gross);
        document.getElementById('cairkanFeeDisplay').innerText = '- Rp ' + new Intl.NumberFormat('id-ID').format(fee);
        document.getElementById('cairkanNetDisplay').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(net);
        document.getElementById('cairkanModal').classList.remove('hidden');
    }

    function closeCairkanModal() {
        document.getElementById('cairkanModal').classList.add('hidden');
    }

    function openConflictModal(trxId, conflictId, conflictPeriode, curPeriode) {
        document.getElementById('conflictTargetTrx').innerText = 'Pesanan: #' + trxId;
        document.getElementById('conflictCurPeriode').innerText = curPeriode || '-';
        document.getElementById('conflictConfId').innerText = '#' + conflictId;
        document.getElementById('conflictConfPeriode').innerText = 'Periode: ' + (conflictPeriode || '-');
        document.getElementById('conflictCancelForm').action = '/worker/transaksi/' + trxId + '/status';
        document.getElementById('conflictModal').classList.remove('hidden');
    }

    function closeConflictModal() {
        document.getElementById('conflictModal').classList.add('hidden');
    }

    @if(session('conflict_popup'))
        document.addEventListener('DOMContentLoaded', function () {
            const cp = @json(session('conflict_popup'));
            if (cp) {
                openConflictModal(cp.id_transaksi, cp.conflict_id, cp.conflict_periode, cp.current_periode);
            }
        });
    @endif
</script>
@endsection
