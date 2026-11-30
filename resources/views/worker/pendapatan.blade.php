@extends('layouts.app')

@section('title', 'Rekap Pendapatan Mitra ART — MyBantu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-8">

    <!-- PAGE HEADER (OCEAN BLUE BANNER) -->
    <div class="ocean-banner rounded-3xl p-7 sm:p-9 text-white shadow-card flex flex-col md:flex-row md:items-end justify-between gap-5">
        <div class="space-y-2">
            <span class="inline-block bg-white/15 border border-white/25 text-white text-sm font-semibold px-4 py-1 rounded-full">
                Saldo &amp; Keuangan Mitra ART
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-white leading-tight">
                Rekap Pendapatan &amp; Pencairan Upah
            </h1>
            <p class="text-base text-ocean-100 max-w-2xl">
                Laporan seluruh penghasilan dari jasa asisten rumah tangga Anda (hak upah bersih 85% setelah 15% biaya layanan platform).
            </p>
        </div>

        <a href="{{ route('worker.transaksi') }}"
           class="inline-flex items-center gap-2 text-[15px] font-semibold text-ocean-800 bg-white hover:bg-ocean-50 px-5 py-3 rounded-full shadow-soft transition-colors flex-shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Daftar Transaksi</span>
        </a>
    </div>

    <!-- STATS CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-3xl p-6 border-2 border-ocean-100 shadow-soft space-y-2.5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-sage-700">Upah Cair (85%)</span>
                <span class="w-10 h-10 rounded-2xl bg-sage-50 border border-sage-200 text-sage-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </span>
            </div>
            <p class="font-display text-2xl sm:text-3xl font-bold text-ocean-900 tabular-nums">
                Rp {{ number_format($totalDiterimaBersih ?? 0, 0, ',', '.') }}
            </p>
            <p class="text-xs text-ink-subtle">Telah dicairkan ke rekening / e-wallet Anda</p>
        </div>

        <div class="bg-white rounded-3xl p-6 border-2 border-ocean-100 shadow-soft space-y-2.5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-700">Saldo Siap Cair</span>
                <span class="w-10 h-10 rounded-2xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <p class="font-display text-2xl sm:text-3xl font-bold text-ocean-900 tabular-nums">
                Rp {{ number_format($totalTertahanBersih ?? 0, 0, ',', '.') }}
            </p>
            <p class="text-xs text-ink-subtle">Upah bersih dari pekerjaan selesai &amp; siap cair</p>
        </div>

        <div class="bg-white rounded-3xl p-6 border-2 border-ocean-100 shadow-soft space-y-2.5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-ocean-700">Biaya Platform (15%)</span>
                <span class="w-10 h-10 rounded-2xl bg-ocean-50 border border-ocean-200 text-ocean-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </span>
            </div>
            <p class="font-display text-2xl sm:text-3xl font-bold text-ocean-900 tabular-nums">
                Rp {{ number_format($totalFeePlatform ?? 0, 0, ',', '.') }}
            </p>
            <p class="text-xs text-ink-subtle">Perlindungan Rekber, garansi &amp; verifikasi</p>
        </div>

        <div class="bg-white rounded-3xl p-6 border-2 border-ocean-100 shadow-soft space-y-2.5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-ocean-700">Pesanan Selesai</span>
                <span class="w-10 h-10 rounded-2xl bg-ocean-100 text-ocean-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                </span>
            </div>
            <p class="font-display text-2xl sm:text-3xl font-bold text-ocean-900 tabular-nums">
                {{ $totalSelesai ?? 0 }} <span class="text-base font-medium text-ink-subtle">Order</span>
            </p>
            <p class="text-xs text-ink-subtle">Total penugasan yang telah tuntas</p>
        </div>
    </div>

    <!-- TABEL RIWAYAT PENDAPATAN -->
    <div class="bg-white rounded-3xl border-2 border-ocean-100 shadow-soft overflow-hidden">
        <div class="p-6 border-b border-ocean-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-xl font-bold text-ocean-900">Rincian Riwayat Pendapatan</h2>
                <p class="text-sm text-ink-muted mt-0.5">Daftar pesanan majikan yang sudah dibayarkan ke Rekber MyBantu</p>
            </div>
            <span class="text-sm font-semibold text-ocean-700 bg-ocean-50 px-4 py-1.5 rounded-full border border-ocean-200 self-start sm:self-auto tabular-nums">
                {{ $transactions->count() }} Data Transaksi
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-ocean-50/80 text-ocean-900 font-semibold uppercase tracking-wider text-xs border-b border-ocean-100">
                    <tr>
                        <th class="px-5 py-4">ID Transaksi</th>
                        <th class="px-5 py-4">Nama Majikan</th>
                        <th class="px-5 py-4">Layanan &amp; Durasi</th>
                        <th class="px-5 py-4">Total Transaksi</th>
                        <th class="px-5 py-4 text-rose-700">Biaya Platform (15%)</th>
                        <th class="px-5 py-4 text-sage-700">Upah Bersih (85%)</th>
                        <th class="px-5 py-4 text-center">Status Pencairan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ocean-100/80 text-ocean-900 tabular-nums">
                    @forelse($transactions as $trx)
                        <tr class="hover:bg-ocean-50/40 transition-colors">
                            <td class="px-5 py-4 font-mono font-bold">#{{ $trx->id_transaksi }}</td>
                            <td class="px-5 py-4 font-semibold">{{ $trx->user->name ?? '-' }}</td>
                            <td class="px-5 py-4">
                                <span class="bg-ocean-50 text-ocean-800 border border-ocean-200 px-3 py-1 rounded-full font-medium text-xs">
                                    {{ $trx->tipe_pekerjaan }} ({{ $trx->jumlah_qty }} {{ stripos($trx->tipe_pekerjaan, 'mingguan') !== false ? 'Minggu' : 'Hari' }})
                                </span>
                            </td>
                            <td class="px-5 py-4 font-medium">Rp {{ number_format($trx->nominal_gross ?? 0, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 font-semibold text-rose-700">- Rp {{ number_format($trx->nominal_fee ?? 0, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 font-bold text-sage-700">Rp {{ number_format($trx->nominal_net ?? 0, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-center">
                                @if($trx->status_dana_terkirim === 'Refund ke Saldo' || strtolower($trx->konfirmasi ?? '') === 'rejected')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        Ditolak (Refund Majikan)
                                    </span>
                                @elseif($trx->status_dana_terkirim === 'Terkirim')
                                    <div class="flex flex-col items-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-sage-50 text-sage-800 border border-sage-200">
                                            Sudah Dicairkan
                                        </span>
                                        @if(!empty($trx->bank_tujuan))
                                            <span class="text-xs text-ink-subtle font-mono mt-1">{{ $trx->bank_tujuan }} · {{ $trx->no_rekening }}</span>
                                        @endif
                                    </div>
                                @elseif($trx->status_selesai === 'Selesai')
                                    <a href="{{ route('worker.transaksi', ['status' => 'jasa_selesai']) }}"
                                       class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold bg-sage-600 hover:bg-sage-700 text-white transition-colors">
                                        Siap Dicairkan &rarr;
                                    </a>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                        Tersimpan di Rekber
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center space-y-3">
                                <div class="w-14 h-14 rounded-2xl bg-ocean-50 border border-ocean-200 text-ocean-600 flex items-center justify-center mx-auto">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="space-y-1">
                                    <p class="font-display text-lg font-bold text-ocean-900">Belum Ada Riwayat Pendapatan</p>
                                    <p class="text-sm text-ink-muted">Pendapatan Anda akan tercatat otomatis begitu majikan memesan dan menyelesaikan pembayaran lewat Rekber.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
