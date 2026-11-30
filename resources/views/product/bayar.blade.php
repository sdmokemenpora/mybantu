@extends('layouts.app')

@section('title', 'Pembayaran Pesanan #' . $transaction->id_transaksi . ' — MyBantu')

@section('content')
@php
    $userSaldo = Auth::guard('web')->user()?->saldo ?? 0;
    $satuanLabel = stripos($transaction->tipe_pekerjaan, 'mingguan') !== false ? 'Minggu' : 'Hari';
    $tanggalMulai = $transaction->date_from
        ? \Carbon\Carbon::parse($transaction->date_from)->format('d F Y')
        : ($dateRange && $dateRange->mulai_bekerja ? \Carbon\Carbon::parse($dateRange->mulai_bekerja)->format('d F Y') : '-');
    $tanggalSelesai = $transaction->date_to
        ? \Carbon\Carbon::parse($transaction->date_to)->format('d F Y')
        : ($dateRange && $dateRange->selesai_bekerja ? \Carbon\Carbon::parse($dateRange->selesai_bekerja)->format('d F Y') : '-');
    $workerLokasi = collect([
        $transaction->worker->kecamatan ?? null,
        $transaction->worker->kabupaten ?? null,
        $transaction->worker->provinsi ?? null,
    ])->filter()->implode(', ');

    $digitsHp = preg_replace('/[^0-9]/', '', $transaction->no_hp ?: '081288997721');
    $vaSuffix = str_pad(substr($digitsHp, -10), 10, '0', STR_PAD_LEFT);
    $digitsTrx = preg_replace('/[^0-9]/', '', $transaction->id_transaksi);
    $retailSuffix = str_pad(substr($digitsTrx, -8), 8, '0', STR_PAD_LEFT);
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10 space-y-7">

    <!-- BREADCRUMB -->
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-sm font-medium text-ink-muted">
        <a href="{{ route('home') }}" class="hover:text-ocean-700 transition-colors">Beranda</a>
        <span class="text-ocean-300">/</span>
        <a href="{{ route('transaksi') }}" class="hover:text-ocean-700 transition-colors">Pesanan Saya</a>
        <span class="text-ocean-300">/</span>
        <span class="text-ocean-900 font-semibold">Pembayaran #{{ $transaction->id_transaksi }}</span>
    </nav>

    <!-- HEADER PEMBAYARAN -->
    <div class="ocean-banner rounded-3xl px-7 py-7 sm:px-9 sm:py-8 text-white shadow-card flex flex-col md:flex-row md:items-center justify-between gap-5">
        <div class="space-y-1.5">
            <p class="text-sm font-medium text-ocean-100">
                Pembayaran Rekening Bersama MyBantu
            </p>
            <h1 class="font-display text-2xl sm:text-3xl lg:text-[34px] font-bold text-white leading-tight">
                Selesaikan Pembayaran Pesanan
            </h1>
            <p class="text-[15px] text-ocean-100">
                Nomor Transaksi: <span class="font-semibold text-white tabular-nums">{{ $transaction->id_transaksi }}</span>
            </p>
        </div>

        <div class="flex items-center flex-shrink-0">
            <span class="inline-flex items-center gap-2.5 bg-white/15 border border-white/25 text-white text-sm font-semibold px-4 py-2.5 rounded-xl whitespace-nowrap">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-300"></span>
                <span>Menunggu Pembayaran</span>
            </span>
        </div>
    </div>

    <!-- CHECKOUT 2 KOLOM LEBAR -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

        <!-- ============================================================== -->
        <!-- KOLOM KIRI (7 KOLOM): PILIH METODE PEMBAYARAN & JAMINAN REKBER -->
        <!-- ============================================================== -->
        <div class="lg:col-span-7 space-y-6">

            <!-- Kartu Pilihan Metode Pembayaran -->
            <section class="bg-white rounded-3xl border border-ocean-200/80 shadow-soft p-6 sm:p-8 space-y-6">
                <div class="border-b border-ocean-100 pb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-display text-xl sm:text-2xl font-bold text-ocean-900">
                            Pilih Metode Pembayaran
                        </h2>
                        <p class="text-sm text-ink-muted mt-1">
                            Pilih kanal pembayaran yang paling nyaman, lalu klik tombol Bayar untuk menampilkan instruksi pembayaran.
                        </p>
                    </div>
                    <span id="label-metode-terpilih" class="text-xs font-semibold text-ocean-800 bg-ocean-50 border border-ocean-200 px-3.5 py-1.5 rounded-full whitespace-nowrap">
                        QRIS &amp; E-Wallet
                    </span>
                </div>

                <!-- 4 Kartu Metode Bersih (Putih-Biru Laut, Ikon Vektor, Instan 0ms) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- 1. QRIS (Terpilih Default) -->
                    <button type="button"
                            onclick="pilihMetode('qris', 'QRIS & E-Wallet')"
                            id="card-qris"
                            class="method-card p-5 rounded-2xl border-2 border-ocean-600 bg-ocean-50/75 ring-2 ring-ocean-500/20 hover:border-ocean-500 transition-all text-left flex items-start gap-4 focus:outline-none focus-visible:ring-4 focus-visible:ring-ocean-500/25">
                        <div class="w-12 h-12 rounded-2xl bg-white border border-ocean-200 text-ocean-700 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 3h2m4 0h-2m0-3v6m-4-6h2" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0 space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-display text-base font-bold text-ocean-900">QRIS &amp; E-Wallet</span>
                                <span class="check-icon inline-flex w-5 h-5 rounded-full bg-ocean-600 text-white items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            </div>
                            <p class="text-sm text-ink-muted leading-snug">
                                GoPay, ShopeePay, OVO, DANA, atau QRIS bank
                            </p>
                        </div>
                    </button>

                    <!-- 2. Virtual Account Bank -->
                    <button type="button"
                            onclick="pilihMetode('va', 'Virtual Account Bank')"
                            id="card-va"
                            class="method-card p-5 rounded-2xl border-2 border-ocean-200/80 bg-white hover:border-ocean-400 hover:bg-ocean-50/35 transition-all text-left flex items-start gap-4 focus:outline-none focus-visible:ring-4 focus-visible:ring-ocean-500/25">
                        <div class="w-12 h-12 rounded-2xl bg-ocean-50 border border-ocean-100 text-ocean-700 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M5 10v8m4-8v8m6-8v8m4-8v8M3 18h18M12 3l9 5H3l9-5z" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0 space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-display text-base font-bold text-ocean-900">Virtual Account Bank</span>
                                <span class="check-icon hidden w-5 h-5 rounded-full bg-ocean-600 text-white items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            </div>
                            <p class="text-sm text-ink-muted leading-snug">
                                Transfer otomatis BCA, Mandiri, BNI, BRI, Permata
                            </p>
                        </div>
                    </button>

                    <!-- 3. Indomaret -->
                    <button type="button"
                            onclick="pilihMetode('indomaret', 'Gerai Indomaret')"
                            id="card-indomaret"
                            class="method-card p-5 rounded-2xl border-2 border-ocean-200/80 bg-white hover:border-ocean-400 hover:bg-ocean-50/35 transition-all text-left flex items-start gap-4 focus:outline-none focus-visible:ring-4 focus-visible:ring-ocean-500/25">
                        <div class="w-12 h-12 rounded-2xl bg-ocean-50 border border-ocean-100 text-ocean-700 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1-5h16l1 5M4 9h16v11H4V9zm5 11v-6h6v6" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0 space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-display text-base font-bold text-ocean-900">Gerai Indomaret</span>
                                <span class="check-icon hidden w-5 h-5 rounded-full bg-ocean-600 text-white items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            </div>
                            <p class="text-sm text-ink-muted leading-snug">
                                Bayar tunai dengan kode pembayaran di kasir Indomaret
                            </p>
                        </div>
                    </button>

                    <!-- 4. Alfamart -->
                    <button type="button"
                            onclick="pilihMetode('alfamart', 'Gerai Alfamart')"
                            id="card-alfamart"
                            class="method-card p-5 rounded-2xl border-2 border-ocean-200/80 bg-white hover:border-ocean-400 hover:bg-ocean-50/35 transition-all text-left flex items-start gap-4 focus:outline-none focus-visible:ring-4 focus-visible:ring-ocean-500/25">
                        <div class="w-12 h-12 rounded-2xl bg-ocean-50 border border-ocean-100 text-ocean-700 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0 space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-display text-base font-bold text-ocean-900">Gerai Alfamart</span>
                                <span class="check-icon hidden w-5 h-5 rounded-full bg-ocean-600 text-white items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            </div>
                            <p class="text-sm text-ink-muted leading-snug">
                                Bayar tunai di kasir gerai Alfamart atau Alfamidi
                            </p>
                        </div>
                    </button>
                </div>

                <div class="pt-2 border-t border-ocean-100 flex items-center gap-2.5 text-sm text-ink-subtle">
                    <svg class="w-4 h-4 text-ocean-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Anda juga dapat mengganti metode pembayaran kapan saja di dalam jendela pembayaran.</span>
                </div>
            </section>

            <!-- Opsi Bayar dengan Saldo Akun (Jika Tersedia) -->
            @if($userSaldo >= $totalHarga)
                <section class="bg-sage-50 rounded-3xl border border-sage-200 p-6 sm:p-7 shadow-soft space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-white border border-sage-200 text-sage-700 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-display text-lg font-bold text-sage-800">Bayar Instan Pakai Saldo Akun</h3>
                                <p class="text-sm text-sage-700">Saldo mencukupi untuk pelunasan langsung tanpa transfer.</p>
                            </div>
                        </div>
                        <span class="font-display text-xl font-bold text-sage-800 tabular-nums">
                            Rp {{ number_format($userSaldo, 0, ',', '.') }}
                        </span>
                    </div>

                    <form action="{{ route('transaksi.bayar.saldo', $transaction->id_transaksi) }}"
                          method="POST"
                          onsubmit="return confirm('Gunakan saldo akun Anda sebesar Rp {{ number_format($totalHarga, 0, ',', '.') }} untuk membayar pesanan ini?')">
                        @csrf
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 bg-sage-600 hover:bg-sage-700 text-white font-semibold text-[15px] py-3.5 px-5 rounded-2xl shadow-soft transition-colors">
                            <span>Bayar Pakai Saldo (Rp {{ number_format($totalHarga, 0, ',', '.') }})</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </form>
                </section>
            @elseif($userSaldo > 0)
                <div class="bg-white rounded-2xl border border-ocean-200/80 px-5 py-4 flex flex-wrap items-center justify-between gap-2 text-sm">
                    <div class="flex items-center gap-2.5 text-ocean-900 font-medium">
                        <svg class="w-5 h-5 text-ocean-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        <span>Saldo Akun Anda: <strong class="tabular-nums">Rp {{ number_format($userSaldo, 0, ',', '.') }}</strong></span>
                    </div>
                    <span class="text-xs font-medium text-ink-subtle tabular-nums">
                        Kurang Rp {{ number_format($totalHarga - $userSaldo, 0, ',', '.') }} dari total tagihan
                    </span>
                </div>
            @endif

            <!-- Jaminan Perlindungan Rekening Bersama -->
            <section class="bg-ocean-50/75 border border-ocean-200 rounded-3xl p-6 flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white border border-ocean-200 text-ocean-700 flex items-center justify-center flex-shrink-0 shadow-2xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div class="space-y-1">
                    <h3 class="font-display text-lg font-bold text-ocean-900">
                        Dilindungi Rekening Bersama MyBantu
                    </h3>
                    <p class="text-sm text-ink-muted leading-relaxed">
                        Dana pembayaran Anda disimpan aman di rekening penampung resmi MyBantu. Upah baru diteruskan kepada Mitra ART setelah pekerjaan selesai dan Anda menyetujuinya.
                    </p>
                </div>
            </section>

            <!-- Navigasi & Aksi Sekunder -->
            <div class="bg-white rounded-3xl border border-ocean-100 shadow-soft p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <a href="{{ route('transaksi') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-ocean-700 hover:text-ocean-900 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Bayar Nanti (Kembali ke Pesanan)</span>
                </a>

                <form action="{{ route('transaksi.cancel', $transaction->id_transaksi) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')"
                      class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="text-sm font-semibold text-rose-700 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 border border-rose-200 px-4 py-2.5 rounded-xl transition-colors">
                        Batalkan Pesanan
                    </button>
                </form>
            </div>

        </div>

        <!-- ============================================================== -->
        <!-- KOLOM KANAN (5 KOLOM, STICKY): RINGKASAN & TOTAL TAGIHAN       -->
        <!-- ============================================================== -->
        <aside class="lg:col-span-5 lg:sticky lg:top-[112px]">
            <div class="bg-white rounded-3xl border border-ocean-200/80 shadow-card overflow-hidden">

                <!-- Header Ringkasan & Profil Mitra ART -->
                <div class="p-6 sm:p-7 border-b border-ocean-100 space-y-5">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-display text-xl font-bold text-ocean-900">Ringkasan Pesanan</h2>
                        <span class="text-xs font-semibold text-ocean-700 bg-ocean-50 border border-ocean-200 px-3 py-1 rounded-lg tabular-nums">
                            ID ART #{{ $transaction->worker->id ?? '-' }}
                        </span>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-ocean-50 overflow-hidden flex-shrink-0 border border-ocean-200">
                            @if(!empty($transaction->worker->foto_path))
                                <img src="{{ asset('storage/' . $transaction->worker->foto_path) }}"
                                     alt="{{ $transaction->worker->fullname }}"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                     class="w-full h-full object-cover">
                                <div style="display:none" class="w-full h-full items-center justify-center bg-ocean-600 text-white font-display font-bold text-xl">
                                    {{ strtoupper(substr($transaction->worker->fullname ?? 'M', 0, 1)) }}
                                </div>
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-ocean-600 text-white font-display font-bold text-xl">
                                    {{ strtoupper(substr($transaction->worker->fullname ?? 'M', 0, 1)) }}
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-display text-lg font-bold text-ocean-900 truncate">
                                {{ $transaction->worker->fullname ?? 'Mitra ART' }}
                            </h3>
                            <p class="text-sm text-ink-muted truncate">
                                {{ $workerLokasi ?: 'Wilayah Jabodetabek' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Rincian Jadwal & Lokasi -->
                <div class="p-6 sm:p-7 border-b border-ocean-100 space-y-3.5 text-[15px]">
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-ink-muted">Tipe Layanan</span>
                        <span class="font-semibold text-ocean-900">{{ $transaction->tipe_pekerjaan }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-ink-muted">Durasi Kerja</span>
                        <span class="font-semibold text-ocean-900 tabular-nums">{{ $transaction->jumlah_qty }} {{ $satuanLabel }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-ink-muted">Tarif Satuan</span>
                        <span class="font-semibold text-ocean-900 tabular-nums">Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-ink-muted">Tanggal Mulai</span>
                        <span class="font-semibold text-ocean-900 tabular-nums">{{ $tanggalMulai }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-ink-muted">Tanggal Selesai</span>
                        <span class="font-semibold text-ocean-900 tabular-nums">{{ $tanggalSelesai }}</span>
                    </div>
                    @if(!empty($transaction->no_hp))
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-ink-muted">No. HP Pemesan</span>
                            <span class="font-semibold text-ocean-900 tabular-nums">{{ $transaction->no_hp }}</span>
                        </div>
                    @endif
                    @if(!empty($transaction->alamat_pemesan))
                        <div class="pt-3 border-t border-ocean-100 space-y-1">
                            <span class="text-sm font-semibold text-ocean-900 block">Alamat Penugasan</span>
                            <p class="text-sm text-ink-muted leading-relaxed">
                                {{ $transaction->alamat_pemesan }}, {{ $transaction->kabupaten }}, {{ $transaction->provinsi }}
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Total Tagihan & Tombol Bayar Utama -->
                <div class="p-6 sm:p-7 bg-ocean-50/55 space-y-5">
                    <div class="space-y-2 text-sm">
                        <div class="flex items-center justify-between text-ink-muted">
                            <span>Biaya Perlindungan Rekber</span>
                            <span class="font-semibold text-sage-700">Termasuk</span>
                        </div>
                        <div class="pt-2 border-t border-ocean-200/70 flex items-baseline justify-between gap-3">
                            <span class="text-base font-bold text-ocean-900">Total Tagihan</span>
                            <span class="font-display text-3xl font-bold text-ocean-800 tabular-nums">
                                Rp {{ number_format($totalHarga, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <button id="pay-button"
                            type="button"
                            onclick="bukaModalPembayaran()"
                            class="w-full bg-ocean-600 hover:bg-ocean-700 active:scale-[0.99] text-white font-semibold text-base py-4 px-6 rounded-2xl shadow-soft transition-all flex items-center justify-center gap-2.5">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span id="pay-button-text">Bayar via QRIS &amp; E-Wallet</span>
                    </button>

                    <p class="text-xs text-center text-ink-subtle">
                        Sistem Pembayaran Resmi Rekening Bersama MyBantu &middot; Verifikasi Instan
                    </p>
                </div>

            </div>
        </aside>

    </div>

</div>

<!-- ====================================================================== -->
<!-- MODAL PEMBAYARAN INTERAKTIF BAWAAN MYBANTU (INSTAN & ANTI-ERROR)       -->
<!-- ====================================================================== -->
<div id="paymentModal"
     onclick="if (event.target === this) tutupModalPembayaran();"
     class="fixed inset-0 z-50 hidden overflow-y-auto bg-ocean-950/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-xl w-full shadow-popover border border-ocean-200 overflow-hidden my-6">

        <!-- Header Modal -->
        <div class="ocean-banner px-6 py-5 text-white flex items-start justify-between gap-4">
            <div class="space-y-1">
                <p class="text-xs font-medium text-ocean-100">Pembayaran Rekening Bersama MyBantu</p>
                <h3 class="font-display text-2xl font-bold text-white leading-tight" id="modalMethodHeading">
                    QRIS &amp; E-Wallet
                </h3>
                <p class="text-xs text-ocean-100 tabular-nums">
                    Pesanan #{{ $transaction->id_transaksi }}
                </p>
            </div>
            <button type="button"
                    onclick="tutupModalPembayaran()"
                    aria-label="Tutup jendela pembayaran"
                    class="w-9 h-9 rounded-xl bg-white/15 hover:bg-white/25 text-white inline-flex items-center justify-center transition-colors flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Bar Ringkas Nominal & Batas Waktu -->
        <div class="px-6 py-4 bg-ocean-50/75 border-b border-ocean-100 flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-medium text-ink-subtle">Total yang Harus Dibayar</p>
                <p class="font-display text-2xl font-bold text-ocean-900 tabular-nums">
                    Rp {{ number_format($totalHarga, 0, ',', '.') }}
                </p>
            </div>
            <div class="text-right">
                <p class="text-xs font-medium text-ink-subtle">Batas Waktu</p>
                <p id="modalCountdown" class="text-sm font-bold text-ocean-700 tabular-nums">23:59:59</p>
            </div>
        </div>

        <!-- Tab Ganti Metode Cepat di Dalam Modal -->
        <div class="px-6 pt-4 flex flex-wrap gap-2">
            <button type="button" onclick="pilihMetode('qris', 'QRIS & E-Wallet')" id="modalTab-qris"
                    class="modal-tab px-3.5 py-1.5 rounded-xl text-xs font-semibold border transition-colors">
                QRIS
            </button>
            <button type="button" onclick="pilihMetode('va', 'Virtual Account Bank')" id="modalTab-va"
                    class="modal-tab px-3.5 py-1.5 rounded-xl text-xs font-semibold border transition-colors">
                VA Bank
            </button>
            <button type="button" onclick="pilihMetode('indomaret', 'Gerai Indomaret')" id="modalTab-indomaret"
                    class="modal-tab px-3.5 py-1.5 rounded-xl text-xs font-semibold border transition-colors">
                Indomaret
            </button>
            <button type="button" onclick="pilihMetode('alfamart', 'Gerai Alfamart')" id="modalTab-alfamart"
                    class="modal-tab px-3.5 py-1.5 rounded-xl text-xs font-semibold border transition-colors">
                Alfamart
            </button>
        </div>

        <!-- Konten Dinamis Berdasarkan Metode -->
        <div class="p-6 space-y-5">

            <!-- PANEL 1: QRIS & E-WALLET -->
            <div id="panel-qris" class="payment-panel space-y-4">
                <div class="bg-skycanvas/60 border border-ocean-200/80 rounded-2xl p-5 flex flex-col items-center text-center space-y-3">
                    <span class="text-xs font-bold tracking-wider text-ocean-800 bg-white border border-ocean-200 px-3 py-1 rounded-full">
                        QRIS RESMI MYBANTU &middot; NMID ID102600088192
                    </span>

                    <!-- Crisp Vector QR Visual -->
                    <div class="bg-white p-4 rounded-2xl border-2 border-ocean-200 shadow-soft inline-block">
                        <svg viewBox="0 0 120 120" class="w-44 h-44 text-ocean-950" fill="currentColor" aria-label="Kode QR Pembayaran MyBantu">
                            <!-- Top-left finder -->
                            <path d="M8 8h28v28H8V8zm5 5v18h18V13H13zm5 5h8v8h-8v-8z"/>
                            <!-- Top-right finder -->
                            <path d="M84 8h28v28H84V8zm5 5v18h18V13H89zm5 5h8v8h-8v-8z"/>
                            <!-- Bottom-left finder -->
                            <path d="M8 84h28v28H8V84zm5 5v18h18V89H13zm5 5h8v8h-8v-8z"/>
                            <!-- Data modules -->
                            <rect x="44" y="10" width="6" height="6"/><rect x="56" y="10" width="6" height="6"/><rect x="68" y="10" width="6" height="6"/>
                            <rect x="44" y="22" width="12" height="6"/><rect x="62" y="22" width="12" height="6"/>
                            <rect x="50" y="34" width="6" height="6"/><rect x="62" y="34" width="6" height="6"/><rect x="74" y="34" width="6" height="6"/>
                            <rect x="10" y="44" width="6" height="6"/><rect x="22" y="44" width="12" height="6"/><rect x="44" y="44" width="12" height="12"/>
                            <rect x="62" y="44" width="6" height="6"/><rect x="74" y="44" width="12" height="6"/><rect x="94" y="44" width="16" height="6"/>
                            <rect x="10" y="56" width="12" height="6"/><rect x="28" y="56" width="6" height="12"/><rect x="62" y="56" width="12" height="6"/>
                            <rect x="80" y="56" width="6" height="6"/><rect x="94" y="56" width="6" height="12"/><rect x="106" y="56" width="6" height="6"/>
                            <rect x="10" y="68" width="6" height="6"/><rect x="22" y="68" width="6" height="6"/><rect x="44" y="64" width="6" height="12"/>
                            <rect x="56" y="68" width="12" height="6"/><rect x="74" y="68" width="12" height="6"/><rect x="106" y="68" width="6" height="12"/>
                            <rect x="44" y="84" width="12" height="6"/><rect x="62" y="84" width="6" height="12"/><rect x="74" y="84" width="18" height="6"/>
                            <rect x="98" y="84" width="12" height="6"/><rect x="44" y="96" width="6" height="14"/><rect x="56" y="102" width="18" height="8"/>
                            <rect x="80" y="96" width="12" height="14"/><rect x="98" y="96" width="14" height="6"/><rect x="104" y="106" width="8" height="6"/>
                        </svg>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-1.5 text-xs font-semibold text-ocean-800">
                        <span class="bg-white border border-ocean-200 px-2.5 py-1 rounded-lg">GoPay</span>
                        <span class="bg-white border border-ocean-200 px-2.5 py-1 rounded-lg">ShopeePay</span>
                        <span class="bg-white border border-ocean-200 px-2.5 py-1 rounded-lg">OVO</span>
                        <span class="bg-white border border-ocean-200 px-2.5 py-1 rounded-lg">DANA</span>
                        <span class="bg-white border border-ocean-200 px-2.5 py-1 rounded-lg">Mobile Banking</span>
                    </div>
                    <p class="text-xs text-ink-muted max-w-sm leading-relaxed">
                        Buka aplikasi e-wallet atau mobile banking Anda, pindai kode QR di atas, lalu tekan tombol konfirmasi di bawah setelah berhasil membayar.
                    </p>
                </div>
            </div>

            <!-- PANEL 2: VIRTUAL ACCOUNT BANK -->
            <div id="panel-va" class="payment-panel hidden space-y-4">
                <div class="space-y-2">
                    <p class="text-sm font-semibold text-ocean-900">Pilih Bank Tujuan Transfer</p>
                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-2">
                        <button type="button" onclick="pilihBankVa('va_bca', 'BCA Virtual Account', '8801{{ $vaSuffix }}')" id="bank-va_bca"
                                class="va-bank-btn py-2.5 px-2 rounded-xl border-2 text-xs font-bold transition-colors">BCA</button>
                        <button type="button" onclick="pilihBankVa('va_mandiri', 'Mandiri Virtual Account', '8902{{ $vaSuffix }}')" id="bank-va_mandiri"
                                class="va-bank-btn py-2.5 px-2 rounded-xl border-2 text-xs font-bold transition-colors">Mandiri</button>
                        <button type="button" onclick="pilihBankVa('va_bni', 'BNI Virtual Account', '8808{{ $vaSuffix }}')" id="bank-va_bni"
                                class="va-bank-btn py-2.5 px-2 rounded-xl border-2 text-xs font-bold transition-colors">BNI</button>
                        <button type="button" onclick="pilihBankVa('va_bri', 'BRI Virtual Account', '8810{{ $vaSuffix }}')" id="bank-va_bri"
                                class="va-bank-btn py-2.5 px-2 rounded-xl border-2 text-xs font-bold transition-colors">BRI</button>
                        <button type="button" onclick="pilihBankVa('va_permata', 'Permata Virtual Account', '8520{{ $vaSuffix }}')" id="bank-va_permata"
                                class="va-bank-btn py-2.5 px-2 rounded-xl border-2 text-xs font-bold transition-colors">Permata</button>
                    </div>
                </div>

                <div class="bg-skycanvas/70 border border-ocean-200 rounded-2xl p-5 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span id="vaBankTitle" class="text-sm font-bold text-ocean-900">BCA Virtual Account</span>
                        <span class="text-xs font-semibold text-ocean-700 bg-white border border-ocean-200 px-2.5 py-0.5 rounded-lg">a.n. PT MyBantu Rekber</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 bg-white border border-ocean-200 rounded-xl px-4 py-3">
                        <span id="vaNumberDisplay" class="font-display text-lg sm:text-xl font-bold text-ocean-900 tracking-wider tabular-nums">8801{{ $vaSuffix }}</span>
                        <button type="button"
                                onclick="salinTeks('vaNumberDisplay', this)"
                                class="text-xs font-semibold text-ocean-700 hover:text-ocean-900 bg-ocean-50 hover:bg-ocean-100 border border-ocean-200 px-3 py-1.5 rounded-lg transition-colors flex-shrink-0">
                            Salin
                        </button>
                    </div>
                    <ol class="text-xs text-ink-muted list-decimal pl-4 space-y-1 leading-relaxed">
                        <li>Buka aplikasi Mobile Banking atau ATM bank pilihan Anda.</li>
                        <li>Pilih menu <strong>Transfer &rarr; Virtual Account</strong> lalu masukkan nomor VA di atas.</li>
                        <li>Pastikan nominal <strong>Rp {{ number_format($totalHarga, 0, ',', '.') }}</strong> sesuai, selesaikan transfer, lalu klik konfirmasi di bawah.</li>
                    </ol>
                </div>
            </div>

            <!-- PANEL 3: GERAI INDOMARET -->
            <div id="panel-indomaret" class="payment-panel hidden space-y-4">
                <div class="bg-skycanvas/70 border border-ocean-200 rounded-2xl p-5 space-y-3.5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold text-ocean-900">Kode Pembayaran Indomaret</span>
                        <span class="text-xs font-semibold text-ocean-700 bg-white border border-ocean-200 px-2.5 py-0.5 rounded-lg">Merchant: MyBantu</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 bg-white border border-ocean-200 rounded-xl px-4 py-3">
                        <span id="indomaretCodeDisplay" class="font-display text-xl font-bold text-ocean-900 tracking-wider tabular-nums">MBY-IDM-{{ $retailSuffix }}</span>
                        <button type="button"
                                onclick="salinTeks('indomaretCodeDisplay', this)"
                                class="text-xs font-semibold text-ocean-700 hover:text-ocean-900 bg-ocean-50 hover:bg-ocean-100 border border-ocean-200 px-3 py-1.5 rounded-lg transition-colors flex-shrink-0">
                            Salin
                        </button>
                    </div>
                    <ol class="text-xs text-ink-muted list-decimal pl-4 space-y-1 leading-relaxed">
                        <li>Kunjungi gerai <strong>Indomaret</strong> terdekat dan informasikan ke kasir ingin membayar tagihan <strong>MyBantu</strong>.</li>
                        <li>Tunjukkan kode pembayaran di atas dan bayar sebesar <strong>Rp {{ number_format($totalHarga, 0, ',', '.') }}</strong>.</li>
                        <li>Simpan struk pembayaran lalu klik tombol konfirmasi di bawah.</li>
                    </ol>
                </div>
            </div>

            <!-- PANEL 4: GERAI ALFAMART -->
            <div id="panel-alfamart" class="payment-panel hidden space-y-4">
                <div class="bg-skycanvas/70 border border-ocean-200 rounded-2xl p-5 space-y-3.5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold text-ocean-900">Kode Pembayaran Alfamart / Alfamidi</span>
                        <span class="text-xs font-semibold text-ocean-700 bg-white border border-ocean-200 px-2.5 py-0.5 rounded-lg">Merchant: MyBantu</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 bg-white border border-ocean-200 rounded-xl px-4 py-3">
                        <span id="alfamartCodeDisplay" class="font-display text-xl font-bold text-ocean-900 tracking-wider tabular-nums">MBY-ALF-{{ $retailSuffix }}</span>
                        <button type="button"
                                onclick="salinTeks('alfamartCodeDisplay', this)"
                                class="text-xs font-semibold text-ocean-700 hover:text-ocean-900 bg-ocean-50 hover:bg-ocean-100 border border-ocean-200 px-3 py-1.5 rounded-lg transition-colors flex-shrink-0">
                            Salin
                        </button>
                    </div>
                    <ol class="text-xs text-ink-muted list-decimal pl-4 space-y-1 leading-relaxed">
                        <li>Kunjungi gerai <strong>Alfamart atau Alfamidi</strong> terdekat dan sebutkan pembayaran tagihan <strong>MyBantu</strong> kepada kasir.</li>
                        <li>Tunjukkan kode pembayaran di atas dan bayar sebesar <strong>Rp {{ number_format($totalHarga, 0, ',', '.') }}</strong>.</li>
                        <li>Simpan struk pembayaran lalu klik tombol konfirmasi di bawah.</li>
                    </ol>
                </div>
            </div>

            <!-- Form Konfirmasi Pembayaran Selesai -->
            <form id="confirmPaymentForm"
                  action="{{ route('transaksi.bayar.proses', $transaction->id_transaksi) }}"
                  method="POST"
                  onsubmit="onSubmitPembayaran()"
                  class="pt-2 border-t border-ocean-100 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                @csrf
                <input type="hidden" name="payment_type" id="modalPaymentType" value="qris">

                <button type="button"
                        onclick="tutupModalPembayaran()"
                        class="sm:w-1/3 bg-skycanvas hover:bg-ocean-100 text-ocean-800 border border-ocean-200 font-semibold py-3.5 px-4 rounded-xl text-sm transition-colors">
                    Tutup
                </button>
                <button id="confirmPaymentBtn"
                        type="submit"
                        class="sm:flex-1 bg-ocean-600 hover:bg-ocean-700 text-white font-semibold py-3.5 px-5 rounded-xl text-sm shadow-soft transition-colors inline-flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span id="confirmPaymentBtnText">Konfirmasi Pembayaran Selesai</span>
                </button>
            </form>

        </div>
    </div>
</div>

<script>
    let selectedChannel = 'qris';
    let selectedLabel = 'QRIS & E-Wallet';
    let selectedVaCode = 'va_bca';
    let countdownSeconds = 24 * 60 * 60 - 1;
    let countdownTimer = null;

    function highlightSelectedCard(channel) {
        document.querySelectorAll('.method-card').forEach(card => {
            card.classList.remove('border-ocean-600', 'bg-ocean-50/75', 'ring-2', 'ring-ocean-500/20');
            card.classList.add('border-ocean-200/80', 'bg-white');
            const check = card.querySelector('.check-icon');
            if (check) {
                check.classList.add('hidden');
                check.classList.remove('inline-flex');
            }
        });

        const activeCard = document.getElementById('card-' + channel);
        if (activeCard) {
            activeCard.classList.remove('border-ocean-200/80', 'bg-white');
            activeCard.classList.add('border-ocean-600', 'bg-ocean-50/75', 'ring-2', 'ring-ocean-500/20');
            const check = activeCard.querySelector('.check-icon');
            if (check) {
                check.classList.remove('hidden');
                check.classList.add('inline-flex');
            }
        }
    }

    function syncModalPanel(channel, label) {
        const heading = document.getElementById('modalMethodHeading');
        if (heading) heading.innerText = label;

        document.querySelectorAll('.payment-panel').forEach(p => p.classList.add('hidden'));
        const panel = document.getElementById('panel-' + channel);
        if (panel) panel.classList.remove('hidden');

        document.querySelectorAll('.modal-tab').forEach(tab => {
            tab.classList.remove('bg-ocean-600', 'text-white', 'border-ocean-600');
            tab.classList.add('bg-white', 'text-ocean-800', 'border-ocean-200', 'hover:bg-ocean-50');
        });
        const activeTab = document.getElementById('modalTab-' + channel);
        if (activeTab) {
            activeTab.classList.remove('bg-white', 'text-ocean-800', 'border-ocean-200', 'hover:bg-ocean-50');
            activeTab.classList.add('bg-ocean-600', 'text-white', 'border-ocean-600');
        }

        const hiddenType = document.getElementById('modalPaymentType');
        if (hiddenType) {
            hiddenType.value = (channel === 'va') ? selectedVaCode : channel;
        }
    }

    function pilihMetode(channel, label) {
        selectedChannel = channel;
        selectedLabel = label;

        const labelEl = document.getElementById('label-metode-terpilih');
        if (labelEl) labelEl.innerText = label;

        const btnText = document.getElementById('pay-button-text');
        if (btnText) btnText.innerText = 'Bayar via ' + label;

        highlightSelectedCard(channel);
        syncModalPanel(channel, label);
    }

    function pilihBankVa(code, bankTitle, vaNumber) {
        selectedVaCode = code;
        const titleEl = document.getElementById('vaBankTitle');
        const numEl = document.getElementById('vaNumberDisplay');
        if (titleEl) titleEl.innerText = bankTitle;
        if (numEl) numEl.innerText = vaNumber;

        document.querySelectorAll('.va-bank-btn').forEach(btn => {
            btn.classList.remove('border-ocean-600', 'bg-ocean-600', 'text-white');
            btn.classList.add('border-ocean-200', 'bg-white', 'text-ocean-900', 'hover:bg-ocean-50');
        });
        const activeBtn = document.getElementById('bank-' + code);
        if (activeBtn) {
            activeBtn.classList.remove('border-ocean-200', 'bg-white', 'text-ocean-900', 'hover:bg-ocean-50');
            activeBtn.classList.add('border-ocean-600', 'bg-ocean-600', 'text-white');
        }

        if (selectedChannel === 'va') {
            const hiddenType = document.getElementById('modalPaymentType');
            if (hiddenType) hiddenType.value = code;
        }
    }

    function bukaModalPembayaran() {
        syncModalPanel(selectedChannel, selectedLabel);
        const modal = document.getElementById('paymentModal');
        if (modal) {
            modal.classList.remove('hidden');
        }
        startCountdown();
    }

    function tutupModalPembayaran() {
        const modal = document.getElementById('paymentModal');
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    function startCountdown() {
        if (countdownTimer) return;
        const el = document.getElementById('modalCountdown');
        countdownTimer = setInterval(function () {
            if (countdownSeconds <= 0) {
                clearInterval(countdownTimer);
                return;
            }
            countdownSeconds--;
            const h = String(Math.floor(countdownSeconds / 3600)).padStart(2, '0');
            const m = String(Math.floor((countdownSeconds % 3600) / 60)).padStart(2, '0');
            const s = String(countdownSeconds % 60).padStart(2, '0');
            if (el) el.innerText = h + ':' + m + ':' + s;
        }, 1000);
    }

    function salinTeks(elementId, buttonEl) {
        const target = document.getElementById(elementId);
        if (!target) return;
        const text = target.innerText.trim();

        const showCopied = function () {
            const orig = buttonEl.innerText;
            buttonEl.innerText = 'Tersalin';
            setTimeout(function () {
                buttonEl.innerText = orig;
            }, 1600);
        };

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(showCopied).catch(showCopied);
        } else {
            const temp = document.createElement('textarea');
            temp.value = text;
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            document.body.removeChild(temp);
            showCopied();
        }
    }

    function onSubmitPembayaran() {
        const btn = document.getElementById('confirmPaymentBtn');
        const txt = document.getElementById('confirmPaymentBtnText');
        if (btn) btn.disabled = true;
        if (txt) txt.innerText = 'Memverifikasi Pembayaran...';
    }

    document.addEventListener('DOMContentLoaded', function () {
        pilihBankVa('va_bca', 'BCA Virtual Account', '8801{{ $vaSuffix }}');
        pilihMetode('qris', 'QRIS & E-Wallet');
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            tutupModalPembayaran();
        }
    });
</script>
@endsection
