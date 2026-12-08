@extends('layouts.app')

@section('title', 'Pesanan Saya — MyBantu')

@section('content')
@php
    $currentUserSaldo = Auth::guard('web')->user()?->saldo ?? 0;
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10 space-y-7">

    <!-- PAGE HEADER (OCEAN BLUE BANNER) -->
    <div class="ocean-banner rounded-3xl px-7 py-7 sm:px-9 sm:py-8 text-white shadow-card flex flex-col md:flex-row md:items-center justify-between gap-5">
        <div class="space-y-1.5">
            <p class="text-sm font-medium text-ocean-100">
                Manajemen Pesanan Majikan
            </p>
            <h1 class="font-display text-2xl sm:text-3xl lg:text-[34px] font-bold text-white leading-tight">
                Daftar Pesanan &amp; Jadwal Kerja ART
            </h1>
            <p class="text-[15px] text-ocean-100/95 max-w-2xl leading-relaxed">
                Pantau pembayaran Rekening Bersama, status konfirmasi Mitra ART, dan perkembangan pekerjaan di rumah Anda.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 flex-shrink-0">
            <a href="{{ route('transaksi.sop.history') }}"
               class="inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-white/15 hover:bg-white/25 border border-white/30 px-5 py-3.5 rounded-2xl transition-colors">
                <span>Riwayat Laporan SOP</span>
            </a>
            <a href="{{ route('product') }}"
               class="inline-flex items-center justify-center gap-2 text-[15px] font-bold text-ocean-800 bg-white hover:bg-ocean-50 px-6 py-3.5 rounded-2xl shadow-soft transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Pesan Asisten Baru</span>
            </a>
        </div>
    </div>

    <!-- SALDO REFUND BANNER (JIKA ADA SALDO) -->
    @if($currentUserSaldo > 0)
        <div class="bg-sage-50 border border-sage-200 rounded-3xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-soft">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white border border-sage-200 text-sage-700 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-sage-700">Saldo Akun MyBantu Tersedia</p>
                    <p class="font-display text-2xl sm:text-3xl font-bold text-sage-800 tabular-nums">
                        Rp {{ number_format($currentUserSaldo, 0, ',', '.') }}
                    </p>
                </div>
            </div>
            <p class="text-sm text-sage-800/90 max-w-md leading-relaxed">
                Dana refund tersimpan aman di saldo akun Anda dan dapat langsung digunakan untuk membayar pesanan Mitra ART berikutnya secara instan.
            </p>
        </div>
    @endif

    <!-- FILTER STATUS PESANAN (BIRU LAUT RAPI, TANPA TAB HITAM) -->
    <div class="bg-white rounded-3xl border border-ocean-200/80 shadow-soft p-5 space-y-3">
        <p class="text-sm font-semibold text-ocean-900">Filter Status Pesanan</p>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('transaksi') }}"
               class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors border {{ !request('status') ? 'bg-ocean-600 text-white border-ocean-600 shadow-soft' : 'bg-skycanvas/50 text-ocean-900 border-ocean-200/80 hover:bg-ocean-50' }}">
                Semua Pesanan
            </a>
            <a href="{{ route('transaksi', ['status' => 'belum_bayar']) }}"
               class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors border {{ request('status') == 'belum_bayar' ? 'bg-ocean-600 text-white border-ocean-600 shadow-soft' : 'bg-skycanvas/50 text-ocean-900 border-ocean-200/80 hover:bg-ocean-50' }}">
                Belum Bayar
            </a>
            <a href="{{ route('transaksi', ['status' => 'menunggu_konfirmasi']) }}"
               class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors border {{ request('status') == 'menunggu_konfirmasi' ? 'bg-ocean-600 text-white border-ocean-600 shadow-soft' : 'bg-skycanvas/50 text-ocean-900 border-ocean-200/80 hover:bg-ocean-50' }}">
                Menunggu Konfirmasi
            </a>
            <a href="{{ route('transaksi', ['status' => 'status_bekerja']) }}"
               class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors border {{ request('status') == 'status_bekerja' ? 'bg-ocean-600 text-white border-ocean-600 shadow-soft' : 'bg-skycanvas/50 text-ocean-900 border-ocean-200/80 hover:bg-ocean-50' }}">
                Sedang Bekerja
            </a>
            <a href="{{ route('transaksi', ['status' => 'status_selesai']) }}"
               class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors border {{ request('status') == 'status_selesai' ? 'bg-ocean-600 text-white border-ocean-600 shadow-soft' : 'bg-skycanvas/50 text-ocean-900 border-ocean-200/80 hover:bg-ocean-50' }}">
                Selesai
            </a>
            <a href="{{ route('transaksi', ['status' => 'dibatalkan']) }}"
               class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors border inline-flex items-center gap-2 {{ request('status') == 'dibatalkan' || request('status') == 'cancel' ? 'bg-rose-600 text-white border-rose-600 shadow-soft' : 'bg-white text-rose-700 border-rose-200 hover:bg-rose-50' }}">
                <span>Dibatalkan</span>
                @if(isset($countCancel) && $countCancel > 0)
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold tabular-nums {{ request('status') == 'dibatalkan' || request('status') == 'cancel' ? 'bg-white text-rose-700' : 'bg-rose-100 text-rose-700' }}">
                        {{ $countCancel }}
                    </span>
                @endif
            </a>
        </div>
    </div>

    <!-- DAFTAR TRANSAKSI -->
    <div class="bg-white rounded-3xl border border-ocean-200/80 shadow-soft overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-ocean-50/80 text-ocean-900 font-semibold border-b border-ocean-200/80">
                    <tr>
                        <th class="px-5 py-4">ID Transaksi</th>
                        <th class="px-5 py-4">Mitra ART</th>
                        <th class="px-5 py-4">Layanan &amp; Durasi</th>
                        <th class="px-5 py-4">Total Biaya</th>
                        <th class="px-5 py-4">Periode Kerja</th>
                        <th class="px-5 py-4 text-center">Konfirmasi</th>
                        <th class="px-5 py-4 text-center">Status Kerja</th>
                        <th class="px-5 py-4 text-center">Pembayaran &amp; Aksi</th>
                        <th class="px-5 py-4 text-center">Ulasan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ocean-100/80">
                    @forelse($transactions as $trx)
                        @php
                            $priceRow = null;
                            if ($trx->worker && $trx->worker->prices) {
                                $priceRow = $trx->worker->prices->filter(function($p) use ($trx) {
                                    return stripos($p->tipe_pekerjaan, trim($trx->tipe_pekerjaan)) !== false;
                                })->first();
                            }

                            $hargaSatuan = $priceRow ? $priceRow->harga : ($trx->tipe_pekerjaan === 'Mingguan' ? 750000 : 120000);
                            $totalHarga = $hargaSatuan * ($trx->jumlah_qty ?? 1);

                            $isCancelled = in_array($trx->status_bekerja, ['Dibatalkan', 'Ditolak'])
                                || strtolower($trx->konfirmasi ?? '') === 'rejected'
                                || in_array(strtolower($trx->status_pembayaran ?? ''), ['batal', 'dibatalkan'])
                                || $trx->status_dana_terkirim === 'Refund ke Saldo'
                                || !empty($trx->alasan_cancel);

                            $alasanTampil = $trx->alasan_cancel;
                            if (empty($alasanTampil)) {
                                if ($trx->status_dana_terkirim === 'Refund ke Saldo') {
                                    $alasanTampil = 'Refund (dibatalkan majikan setelah bayar)';
                                } elseif (strtolower($trx->status_pembayaran ?? '') === 'batal') {
                                    $alasanTampil = 'Cancel pesanan ketika belum bayar';
                                } elseif (strtolower($trx->konfirmasi ?? '') === 'rejected' || $trx->status_bekerja === 'Ditolak') {
                                    $alasanTampil = 'Tercancel karena tidak dikonfirmasi oleh Mitra ART';
                                }
                            }
                        @endphp
                        <tr class="hover:bg-ocean-50/40 transition-colors {{ $isCancelled ? 'bg-rose-50/25' : '' }}">
                            <!-- ID Transaksi -->
                            <td class="px-5 py-4 align-top">
                                <span class="font-semibold text-ocean-900 bg-skycanvas px-3 py-1 rounded-lg text-xs border border-ocean-200/80 tabular-nums inline-block">
                                    {{ $trx->id_transaksi }}
                                </span>
                                @if($isCancelled && !empty($alasanTampil))
                                    <div class="mt-2 max-w-[220px]">
                                        <span class="inline-block text-xs font-medium text-rose-700 bg-rose-50 border border-rose-200 rounded-lg px-2 py-1 whitespace-normal leading-snug">
                                            {{ $alasanTampil }}
                                        </span>
                                    </div>
                                @endif
                            </td>

                            <!-- Nama Mitra ART -->
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-ocean-100 text-ocean-700 overflow-hidden flex items-center justify-center font-bold text-sm flex-shrink-0 border border-ocean-200/80">
                                        @if(!empty($trx->worker?->foto_path))
                                            <img src="{{ asset('storage/' . $trx->worker->foto_path) }}"
                                                 alt="{{ $trx->worker->fullname }}"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                 class="w-full h-full object-cover">
                                            <span style="display:none" class="w-full h-full items-center justify-center bg-ocean-600 text-white font-bold">
                                                {{ strtoupper(substr($trx->worker->fullname ?? 'M', 0, 1)) }}
                                            </span>
                                        @else
                                            <span>{{ strtoupper(substr($trx->worker->fullname ?? 'M', 0, 1)) }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold text-ocean-900">{{ $trx->worker->fullname ?? ('Mitra #' . $trx->worker_id) }}</p>
                                        <p class="text-xs text-ink-subtle">{{ $trx->worker->kabupaten ?? 'Wilayah Jabodetabek' }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Layanan & Durasi -->
                            <td class="px-5 py-4 text-ocean-900">
                                <span class="font-semibold">{{ $trx->tipe_pekerjaan }}</span>
                                <span class="text-ink-subtle text-xs block tabular-nums">
                                    {{ $trx->jumlah_qty }} {{ stripos($trx->tipe_pekerjaan, 'mingguan') !== false ? 'Minggu' : 'Hari' }}
                                </span>
                            </td>

                            <!-- Total Biaya -->
                            <td class="px-5 py-4 font-bold text-ocean-700 tabular-nums">
                                Rp {{ number_format($totalHarga, 0, ',', '.') }}
                            </td>

                            <!-- Periode Kerja -->
                            <td class="px-5 py-4 text-ink-muted tabular-nums">
                                <p class="font-semibold text-ocean-900 text-xs">
                                    {{ isset($trx->date_from) ? \Carbon\Carbon::parse($trx->date_from)->format('d M Y') : (isset($trx->mulai_bekerja) ? \Carbon\Carbon::parse($trx->mulai_bekerja)->format('d M Y') : '-') }}
                                </p>
                                <p class="text-xs text-ink-subtle">
                                    s/d {{ isset($trx->date_to) ? \Carbon\Carbon::parse($trx->date_to)->format('d M Y') : (isset($trx->selesai_bekerja) ? \Carbon\Carbon::parse($trx->selesai_bekerja)->format('d M Y') : '-') }}
                                </p>
                            </td>

                            <!-- Konfirmasi -->
                            <td class="px-5 py-4 text-center">
                                @if($isCancelled)
                                    <span class="inline-flex items-center text-xs font-semibold text-rose-700 bg-rose-50 border border-rose-200 px-3 py-1 rounded-full">
                                        Dibatalkan
                                    </span>
                                @elseif(strtolower($trx->konfirmasi) === 'yes')
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-sage-800 bg-sage-50 border border-sage-200 px-3 py-1 rounded-full">
                                        <svg class="w-3.5 h-3.5 text-sage-600" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>Diterima</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200 px-3 py-1 rounded-full">
                                        Menunggu
                                    </span>
                                @endif
                            </td>

                            <!-- Status Kerja -->
                            <td class="px-5 py-4 text-center">
                                @if($isCancelled)
                                    <span class="inline-flex text-xs font-semibold text-ink-subtle bg-skycanvas border border-ocean-100 px-3 py-1 rounded-xl">
                                        Dibatalkan
                                    </span>
                                @elseif($trx->status_selesai === 'Selesai')
                                    <span class="inline-flex text-xs font-semibold text-sage-800 bg-sage-50 border border-sage-200 px-3 py-1 rounded-xl">
                                        Selesai
                                    </span>
                                @elseif($trx->status_bekerja === 'Menunggu Konfirmasi' || $trx->status_selesai === 'Menunggu Konfirmasi')
                                    <span class="inline-flex text-xs font-semibold text-amber-900 bg-amber-100 border border-amber-200 px-3 py-1 rounded-xl">
                                        Review Laporan SOP
                                    </span>
                                @elseif($trx->status_bekerja === 'Revisi SOP')
                                    <span class="inline-flex text-xs font-semibold text-rose-800 bg-rose-100 border border-rose-200 px-3 py-1 rounded-xl">
                                        Perbaikan (Re-work)
                                    </span>
                                @elseif($trx->status_bekerja === 'Proses')
                                    <span class="inline-flex text-xs font-semibold text-ocean-800 bg-ocean-50 border border-ocean-200 px-3 py-1 rounded-xl">
                                        Sedang Bekerja
                                    </span>
                                @elseif($trx->status_bekerja === 'Menunggu' || (strtolower($trx->konfirmasi) === 'yes' && empty($trx->status_bekerja)))
                                    <span class="inline-flex text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200 px-3 py-1 rounded-xl">
                                        Menunggu Jadwal
                                    </span>
                                @elseif($trx->status_bekerja === 'Ditolak' || strtolower($trx->konfirmasi) === 'rejected')
                                    <span class="inline-flex text-xs font-semibold text-rose-700 bg-rose-50 border border-rose-200 px-3 py-1 rounded-xl">
                                        Ditolak
                                    </span>
                                @elseif($trx->status_bekerja)
                                    <span class="inline-flex text-xs font-semibold text-ocean-800 bg-ocean-50 border border-ocean-200 px-3 py-1 rounded-xl">
                                        {{ $trx->status_bekerja }}
                                    </span>
                                @else
                                    <span class="text-ink-subtle text-sm">-</span>
                                @endif
                            </td>

                            <!-- Pembayaran & Aksi -->
                            <td class="px-5 py-4 text-center">
                                @if($isCancelled)
                                    <div class="flex flex-col items-center justify-center gap-1">
                                        @if($trx->status_dana_terkirim === 'Refund ke Saldo' || stripos($alasanTampil, 'refund') !== false || stripos($alasanTampil, 'worker') !== false)
                                            <span class="inline-flex items-center text-xs font-semibold text-sage-800 bg-sage-50 border border-sage-200 px-3 py-1 rounded-full">
                                                Masuk ke Saldo
                                            </span>
                                            <span class="text-xs text-sage-700 font-medium">Refund Selesai</span>
                                        @else
                                            <span class="inline-flex items-center text-xs font-semibold text-ink-muted bg-skycanvas border border-ocean-100 px-3 py-1 rounded-full">
                                                Dibatalkan
                                            </span>
                                            <span class="text-xs text-ink-subtle">Belum Bayar</span>
                                        @endif
                                    </div>
                                @elseif($trx->status_pembayaran === 'Belum Bayar')
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('transaksi.bayar.form', $trx->id_transaksi) }}"
                                           class="bg-ocean-600 hover:bg-ocean-700 text-white px-4 py-2 rounded-xl text-xs font-semibold transition-colors shadow-soft">
                                            Bayar Sekarang
                                        </a>

                                        <form action="{{ route('transaksi.cancel', $trx->id_transaksi) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Batalkan pesanan"
                                                    class="bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 px-3 py-2 rounded-xl text-xs font-semibold transition-colors">
                                                Batal
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="flex flex-col items-center justify-center gap-1.5">
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-sage-800 bg-sage-50 border border-sage-200 px-3 py-1 rounded-full">
                                            <svg class="w-3.5 h-3.5 text-sage-600" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            <span>Lunas (Rekber)</span>
                                        </span>

                                        @if(strtolower($trx->konfirmasi ?? '') === 'yes')
                                            <a href="{{ route('transaksi.sop.report', $trx->id_transaksi) }}"
                                               class="bg-ocean-600 hover:bg-ocean-700 text-white text-xs font-semibold px-3.5 py-1.5 rounded-xl transition-colors shadow-xs">
                                                {{ ($trx->status_bekerja === 'Menunggu Konfirmasi' || $trx->status_selesai === 'Menunggu Konfirmasi') ? 'Review Laporan & Konfirmasi' : 'Lihat Laporan SOP' }}
                                            </a>
                                        @endif

                                        @if(in_array($trx->status_bekerja, ['Proses', 'Menunggu Konfirmasi'], true) && $trx->status_selesai !== 'Selesai')
                                            <form action="{{ route('transaksi.selesaikan', $trx->id_transaksi) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Konfirmasi bahwa Mitra ART telah menyelesaikan pekerjaan dengan baik?')"
                                                  class="inline">
                                                @csrf
                                                <button type="submit"
                                                        class="bg-sage-600 hover:bg-sage-700 text-white text-xs font-semibold px-3.5 py-1.5 rounded-xl transition-colors shadow-soft"
                                                        title="Selesaikan pesanan agar Mitra ART dapat mencairkan dana">
                                                    Konfirmasi Selesai
                                                </button>
                                            </form>
                                        @elseif((strtolower($trx->konfirmasi ?? '') === 'no' || empty($trx->konfirmasi)) && $trx->status_selesai !== 'Selesai')
                                            <form action="{{ route('transaksi.cancel', $trx->id_transaksi) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Mitra ART belum mengonfirmasi pesanan ini. Batalkan pesanan dan kembalikan dana ke Saldo Akun Anda?')"
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="text-xs font-semibold text-rose-700 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 border border-rose-200 px-3 py-1 rounded-lg transition-colors"
                                                        title="Batalkan pesanan dan kembalikan dana ke saldo">
                                                    Batalkan (Refund)
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </td>

                            <!-- Ulasan & Rating -->
                            <td class="px-5 py-4 text-center">
                                @if($trx->rating)
                                    <div class="inline-flex flex-col items-center gap-1">
                                        <span class="font-bold text-amber-600 text-sm tabular-nums">★ {{ $trx->rating }} / 5</span>
                                        <button type="button"
                                                onclick="openRatingModal('{{ $trx->id_transaksi }}', '{{ addslashes($trx->worker->fullname ?? 'Mitra') }}', '{{ $trx->rating }}', '{{ addslashes($trx->ratingData->review ?? '') }}')"
                                                class="text-xs text-ocean-700 hover:underline font-semibold">
                                            Edit Ulasan
                                        </button>
                                    </div>
                                @elseif($trx->status_selesai === 'Selesai')
                                    <button type="button"
                                            onclick="openRatingModal('{{ $trx->id_transaksi }}', '{{ addslashes($trx->worker->fullname ?? 'Mitra') }}', 5, '')"
                                            class="bg-amber-400 hover:bg-amber-500 text-amber-950 font-bold px-3.5 py-2 rounded-xl text-xs shadow-soft transition-colors inline-flex items-center gap-1">
                                        <span>★ Beri Rating</span>
                                    </button>
                                @else
                                    <span class="text-ink-subtle text-sm">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-14 text-center">
                                <div class="max-w-md mx-auto space-y-3">
                                    <div class="w-14 h-14 mx-auto rounded-2xl bg-ocean-50 border border-ocean-200 text-ocean-600 flex items-center justify-center">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                    </div>
                                    <p class="font-display text-lg font-bold text-ocean-900">Belum Ada Pesanan di Kategori Ini</p>
                                    <p class="text-sm text-ink-muted leading-relaxed whitespace-normal">
                                        Silakan pilih kategori status lain atau mulai cari Mitra ART terverifikasi di wilayah Jabodetabek.
                                    </p>
                                    <div class="pt-1">
                                        <a href="{{ route('product') }}"
                                           class="inline-flex items-center gap-2 bg-ocean-600 hover:bg-ocean-700 text-white font-semibold text-sm px-5 py-2.5 rounded-xl shadow-soft transition-colors">
                                            Cari Mitra ART Sekarang
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL POPUP BERI RATING & REVIEW -->
<div id="ratingModal"
     onclick="if (event.target === this) closeRatingModal();"
     class="fixed inset-0 z-50 hidden overflow-y-auto bg-ocean-950/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-popover border border-ocean-200 space-y-6 relative">

        <!-- Modal Header -->
        <div class="flex items-start justify-between border-b border-ocean-100 pb-4 gap-4">
            <div>
                <p class="text-xs font-semibold text-ocean-600">Penilaian Layanan ART</p>
                <h3 class="font-display text-2xl font-bold text-ocean-900 mt-0.5" id="modalWorkerName">Beri Rating Pekerja</h3>
                <p class="text-sm text-ink-subtle tabular-nums mt-0.5" id="modalTrxId">ID Transaksi: -</p>
            </div>
            <button type="button"
                    onclick="closeRatingModal()"
                    aria-label="Tutup modal ulasan"
                    class="text-ink-subtle hover:text-ocean-900 p-2 rounded-xl hover:bg-ocean-50 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Form Rating & Review -->
        <form id="ratingForm" action="" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="rating" id="ratingInput" value="5">

            <!-- Star Rating Interactive Selector -->
            <div class="text-center space-y-2 py-4 px-4 bg-skycanvas/70 rounded-2xl border border-ocean-100">
                <span class="text-sm font-semibold text-ocean-900 block">Tingkat Kepuasan Anda</span>
                <div class="flex items-center justify-center gap-2 text-4xl select-none" id="starContainer">
                    <span class="cursor-pointer transition-transform hover:scale-125 text-amber-400" data-star="1" onclick="setRating(1)">★</span>
                    <span class="cursor-pointer transition-transform hover:scale-125 text-amber-400" data-star="2" onclick="setRating(2)">★</span>
                    <span class="cursor-pointer transition-transform hover:scale-125 text-amber-400" data-star="3" onclick="setRating(3)">★</span>
                    <span class="cursor-pointer transition-transform hover:scale-125 text-amber-400" data-star="4" onclick="setRating(4)">★</span>
                    <span class="cursor-pointer transition-transform hover:scale-125 text-amber-400" data-star="5" onclick="setRating(5)">★</span>
                </div>
                <p class="text-sm font-bold text-amber-700" id="ratingLabel">5 Bintang - Sangat Puas</p>
            </div>

            <!-- Review Textarea -->
            <div class="space-y-1.5">
                <label for="reviewTextarea" class="block text-[15px] font-semibold text-ocean-900">
                    Ulasan &amp; Pengalaman Kerja
                </label>
                <textarea name="review"
                          id="reviewTextarea"
                          rows="4"
                          placeholder="Ceritakan pengalaman Anda (misalnya: datang tepat waktu, hasil bersih dan rapi, komunikasi ramah)..."
                          class="w-full bg-skycanvas/35 border border-ocean-200 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 leading-relaxed focus:bg-white focus:outline-none focus:ring-4 focus:ring-ocean-500/15 focus:border-ocean-500 transition"
                          required></textarea>
                <p class="text-xs text-ink-subtle">Ulasan Anda akan tampil di profil publik mitra untuk membantu keluarga lain memilih ART.</p>
            </div>

            <!-- Modal Action Buttons -->
            <div class="flex items-center gap-3 pt-2">
                <button type="button"
                        onclick="closeRatingModal()"
                        class="flex-1 bg-skycanvas hover:bg-ocean-100 text-ocean-800 border border-ocean-200 font-semibold py-3 px-4 rounded-xl text-[15px] transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 bg-ocean-600 hover:bg-ocean-700 text-white font-semibold py-3 px-4 rounded-xl text-[15px] shadow-soft transition-colors">
                    Kirim Ulasan
                </button>
            </div>
        </form>

    </div>
</div>

<script>
    const ratingLabels = {
        1: '1 Bintang - Sangat Kecewa',
        2: '2 Bintang - Kurang Puas',
        3: '3 Bintang - Cukup Baik',
        4: '4 Bintang - Puas & Rekomendasi',
        5: '5 Bintang - Sangat Puas & Luar Biasa'
    };

    function setRating(val) {
        document.getElementById('ratingInput').value = val;
        document.getElementById('ratingLabel').innerText = ratingLabels[val] || (val + ' Bintang');

        const stars = document.querySelectorAll('#starContainer span');
        stars.forEach(s => {
            const starNum = parseInt(s.getAttribute('data-star'));
            if (starNum <= val) {
                s.innerText = '★';
                s.className = 'cursor-pointer transition-transform hover:scale-125 text-amber-400';
            } else {
                s.innerText = '☆';
                s.className = 'cursor-pointer transition-transform hover:scale-125 text-ocean-200';
            }
        });
    }

    function openRatingModal(trxId, workerName, currentRating, currentReview) {
        document.getElementById('modalWorkerName').innerText = 'Penilaian untuk ' + workerName;
        document.getElementById('modalTrxId').innerText = 'ID Transaksi: #' + trxId;
        document.getElementById('ratingForm').action = '/transaksi/' + trxId + '/rating';
        document.getElementById('reviewTextarea').value = currentReview || '';

        const initialRating = parseInt(currentRating) || 5;
        setRating(initialRating);

        document.getElementById('ratingModal').classList.remove('hidden');
    }

    function closeRatingModal() {
        document.getElementById('ratingModal').classList.add('hidden');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeRatingModal();
        }
    });
</script>
@endsection
