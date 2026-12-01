@extends('layouts.app')

@section('title', 'Onboarding SOP & Kode Etik Mitra ART — MyBantu')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-8">

    <!-- HEADER -->
    <div class="ocean-banner rounded-3xl p-7 sm:p-9 text-white shadow-card space-y-3">
        <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider bg-white/15 border border-white/25 px-3.5 py-1 rounded-full">
            Pelatihan &amp; Standardisasi Mitra ART
        </span>
        <h1 class="font-display text-2xl sm:text-4xl font-bold leading-tight">
            Onboarding SOP &amp; Kode Etik MyBantu
        </h1>
        <p class="text-sm sm:text-base text-ocean-100 max-w-2xl">
            Selesaikan materi singkat, kuis SOP (minimal skor 80), dan tanda tangan Kode Etik digital sebelum menerima pesanan Majikan.
        </p>
        @if($worker->sop_onboarding_passed)
            <div class="inline-flex items-center gap-2 bg-white text-sage-800 text-sm font-bold px-4 py-2 rounded-full shadow-soft">
                <span>✓ Lulus Onboarding SOP</span>
                @if($worker->code_of_ethics_signed_at)
                    <span class="text-xs font-normal text-ink-muted">({{ $worker->code_of_ethics_signed_at->format('d M Y') }})</span>
                @endif
            </div>
        @endif
    </div>

    <!-- 3 PILAR SOP PERILAKU, PRIVASI & KESELAMATAN -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white rounded-3xl p-6 border-2 border-ocean-100 shadow-soft space-y-2.5">
            <span class="inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-ocean-100 text-ocean-700 font-bold">1</span>
            <h2 class="font-display text-lg font-bold text-ocean-900">Penampilan &amp; Sikap</h2>
            <ul class="text-sm text-ink-muted space-y-1.5 list-disc pl-4">
                <li>Berpakaian rapi/atribut MyBantu dan datang tepat waktu.</li>
                <li>Sopan santun kepada seluruh anggota keluarga Majikan.</li>
                <li>Dilarang membawa tamu/teman ke rumah Majikan.</li>
            </ul>
        </div>

        <div class="bg-white rounded-3xl p-6 border-2 border-sage-200 shadow-soft space-y-2.5">
            <span class="inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-sage-100 text-sage-700 font-bold">2</span>
            <h2 class="font-display text-lg font-bold text-ocean-900">Privasi Rumah Pemesan</h2>
            <ul class="text-sm text-ink-muted space-y-1.5 list-disc pl-4">
                <li>Foto bukti hanya pada area tugas, langsung via kamera aplikasi.</li>
                <li>Dilarang memotret dokumen pribadi, kamar terlarang, atau area pribadi di luar tugas.</li>
                <li>Dilarang keras menyebarkan foto rumah pemesan ke media sosial/WhatsApp.</li>
            </ul>
        </div>

        <div class="bg-white rounded-3xl p-6 border-2 border-amber-200 shadow-soft space-y-2.5">
            <span class="inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-amber-100 text-amber-800 font-bold">3</span>
            <h2 class="font-display text-lg font-bold text-ocean-900">Keselamatan &amp; Sanksi</h2>
            <ul class="text-sm text-ink-muted space-y-1.5 list-disc pl-4">
                <li>Jangan mencampur bahan kimia pembersih berbahaya; pastikan ventilasi baik.</li>
                <li>Gunakan tangga stabil &amp; matikan listrik/kompor saat selesai.</li>
                <li>Pelanggaran dikenai sanksi bertingkat: <strong>Peringatan → Suspend → Blokir</strong>.</li>
            </ul>
        </div>
    </div>

    <!-- FORM KUIS SOP + TANDA TANGAN DIGITAL KODE ETIK -->
    <form action="{{ route('worker.onboarding.submit') }}" method="POST" class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-ocean-200/80 shadow-card space-y-7">
        @csrf

        <div class="space-y-5">
            <div>
                <h2 class="font-display text-2xl font-bold text-ocean-900">Kuis Singkat Pemahaman SOP (5 Soal)</h2>
                <p class="text-sm text-ink-muted">Jawab minimal 4 dari 5 soal dengan benar (skor ≥ 80) untuk lulus.</p>
            </div>

            @foreach($questions as $qKey => $q)
                <div class="p-5 rounded-2xl bg-ocean-50/50 border border-ocean-100 space-y-3">
                    <p class="font-semibold text-ocean-900 text-sm sm:text-base">{{ $loop->iteration }}. {{ $q['question'] }}</p>
                    <div class="space-y-2">
                        @foreach($q['options'] as $optKey => $optText)
                            <label class="flex items-start gap-3 p-3 rounded-xl bg-white border border-ocean-100 hover:border-ocean-400 cursor-pointer text-sm text-ocean-900">
                                <input type="radio"
                                       name="answers[{{ $qKey }}]"
                                       value="{{ $optKey }}"
                                       {{ old("answers.{$qKey}") === $optKey ? 'checked' : '' }}
                                       class="mt-0.5 text-ocean-600 focus:ring-ocean-500"
                                       required>
                                <span>{{ $optText }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <!-- KODE ETIK DIGITAL -->
        <div class="pt-6 border-t-2 border-ocean-100 space-y-4">
            <h2 class="font-display text-2xl font-bold text-ocean-900">Tanda Tangan Digital Kode Etik Mitra</h2>

            <label class="flex items-start gap-3 text-sm text-ocean-900 cursor-pointer">
                <input type="checkbox" name="agreed_appearance_ethics" value="1" class="mt-1 w-5 h-5 rounded text-sage-600" {{ old('agreed_appearance_ethics') ? 'checked' : '' }} required>
                <span>Saya berkomitmen menjaga <strong>standar penampilan, sopan santun, ketepatan waktu</strong>, dan tidak membawa tamu ke lokasi kerja.</span>
            </label>

            <label class="flex items-start gap-3 text-sm text-ocean-900 cursor-pointer">
                <input type="checkbox" name="agreed_privacy_rules" value="1" class="mt-1 w-5 h-5 rounded text-sage-600" {{ old('agreed_privacy_rules') ? 'checked' : '' }} required>
                <span>Saya mematuhi <strong>aturan privasi pemesan</strong>: tidak memotret area pribadi di luar tugas dan tidak membagikan foto rumah pemesan ke pihak mana pun.</span>
            </label>

            <label class="flex items-start gap-3 text-sm text-ocean-900 cursor-pointer">
                <input type="checkbox" name="agreed_safety_rules" value="1" class="mt-1 w-5 h-5 rounded text-sage-600" {{ old('agreed_safety_rules') ? 'checked' : '' }} required>
                <span>Saya mematuhi <strong>aturan keselamatan kerja</strong> (bahan kimia, tangga, peralatan) dan bersedia menerima <strong>sanksi bertingkat</strong> (peringatan, suspend, hingga blokir) bila melanggar.</span>
            </label>

            <div class="pt-2">
                <label for="signed_fullname" class="block text-sm font-semibold text-ocean-900 mb-1.5">
                    Ketik Nama Lengkap Anda sebagai Tanda Tangan Digital
                </label>
                <input type="text"
                       id="signed_fullname"
                       name="signed_fullname"
                       value="{{ old('signed_fullname', $worker->fullname) }}"
                       placeholder="Ketik nama lengkap sesuai KTP"
                       class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3 text-base font-semibold text-ocean-900"
                       required>
            </div>
        </div>

        <button type="submit"
                class="w-full bg-sage-600 hover:bg-sage-700 text-white font-bold text-base py-4 px-6 rounded-2xl shadow-soft transition-colors cursor-pointer">
            Kirim Jawaban Kuis &amp; Tandatangani Kode Etik
        </button>
    </form>

</div>
@endsection
