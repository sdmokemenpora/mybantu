@extends('layouts.app')

@section('title', 'Riwayat Laporan Kualitas Kerja SOP — MyBantu')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-7">

    <div class="ocean-banner rounded-3xl p-7 sm:p-9 text-white shadow-card flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <span class="text-xs font-semibold uppercase tracking-wider text-ocean-100">Arsip Kualitas Layanan</span>
            <h1 class="font-display text-2xl sm:text-3xl font-bold">Riwayat Laporan Pekerjaan SOP</h1>
            <p class="text-sm text-ocean-100">Rekam jejak checklist &amp; bukti kerja Mitra ART di rumah Anda dari waktu ke waktu.</p>
        </div>
        <a href="{{ route('transaksi') }}"
           class="inline-flex items-center gap-2 bg-white text-ocean-900 hover:bg-ocean-50 font-semibold text-sm px-5 py-3 rounded-2xl shadow-soft self-start sm:self-auto">
            &larr; Kembali ke Pesanan
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($sessions as $s)
            @php
                $pct = $s->checklistCompletionPercent();
            @endphp
            <div class="bg-white rounded-3xl p-6 border-2 border-ocean-100 shadow-soft flex flex-col justify-between space-y-4">
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-mono font-bold text-ocean-700">#{{ $s->id_transaksi }}</span>
                        <span class="font-semibold text-ink-subtle">{{ $s->work_date->format('d M Y') }}</span>
                    </div>
                    <h2 class="font-display text-xl font-bold text-ocean-900">{{ $s->worker->fullname ?? 'Mitra ART' }}</h2>
                    <div class="flex flex-wrap gap-2 text-xs">
                        <span class="bg-sage-50 text-sage-800 border border-sage-200 font-semibold px-2.5 py-1 rounded-full">
                            Checklist {{ $pct }}%
                        </span>
                        <span class="bg-ocean-50 text-ocean-800 border border-ocean-200 font-semibold px-2.5 py-1 rounded-full">
                            {{ $s->evidences->count() }} Bukti Kamera
                        </span>
                    </div>
                </div>

                <a href="{{ route('transaksi.sop.report', ['idTransaksi' => $s->id_transaksi, 'date' => $s->work_date->format('Y-m-d')]) }}"
                   class="w-full inline-flex items-center justify-center bg-ocean-600 hover:bg-ocean-700 text-white font-semibold text-sm py-2.5 px-4 rounded-xl transition-colors">
                    Buka Laporan Lengkap &rarr;
                </a>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-3xl p-12 text-center border-2 border-ocean-100 shadow-soft space-y-2">
                <h2 class="font-display text-xl font-bold text-ocean-900">Belum Ada Riwayat Laporan SOP</h2>
                <p class="text-sm text-ink-muted">Laporan pekerjaan otomatis akan tersimpan di sini setelah Anda memesan jasa Mitra ART.</p>
            </div>
        @endforelse
    </div>

    <div>
        {{ $sessions->links() }}
    </div>

</div>
@endsection
