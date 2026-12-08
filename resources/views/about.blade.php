@extends('layouts.app')

@section('title', 'Cara Kerja & Rekening Bersama — MyBantu')

@section('content')
<div>

    <!-- RICH OCEAN-BLUE HEADER BANNER -->
    <section class="ocean-banner text-white py-14 sm:py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <span class="inline-block text-sm font-semibold bg-white/15 border border-white/25 text-white px-4 py-1.5 rounded-full">
                Tentang MyBantu &amp; Perlindungan Rekber
            </span>
            <h1 class="font-display text-3xl sm:text-5xl font-bold text-white leading-tight">
                Layanan Asisten Rumah Tangga yang Aman, Hangat, dan Adil untuk Keluarga
            </h1>
            <p class="text-base sm:text-lg text-ocean-100 leading-relaxed max-w-2xl mx-auto">
                MyBantu menghubungkan keluarga di Jabodetabek dengan Mitra ART terverifikasi melalui pemeriksaan identitas resmi dan sistem Rekening Bersama yang melindungi kedua belah pihak.
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-7 space-y-14 pb-10 relative z-10">

        <!-- BAGIAN 1: ALUR REKBER -->
        <section class="bg-white rounded-[32px] p-7 sm:p-12 border-2 border-ocean-200/80 shadow-card space-y-10">
            <div class="max-w-2xl space-y-2.5">
                <span class="inline-block text-sm font-semibold text-ocean-700 bg-ocean-100 px-3.5 py-1 rounded-full">Proteksi Finansial</span>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-ocean-900">
                    Cara Kerja Rekening Bersama (Rekber) MyBantu
                </h2>
                <p class="text-base text-ink-muted leading-relaxed">
                    Seluruh pembayaran ditahan di rekening penampung resmi platform hingga pekerjaan benar-benar selesai dan dikonfirmasi oleh majikan.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-ocean-50/75 p-6 rounded-2xl border border-ocean-200 space-y-3.5">
                    <span class="inline-flex w-10 h-10 rounded-2xl bg-ocean-600 text-white font-display font-bold text-lg items-center justify-center">1</span>
                    <h3 class="font-display text-lg font-bold text-ocean-900">Pemesanan &amp; Transfer Rekber</h3>
                    <p class="text-sm text-ink-muted leading-relaxed">
                        Majikan memilih jadwal harian atau mingguan, lalu menyelesaikan pembayaran ke rekening penampung resmi MyBantu.
                    </p>
                </div>

                <div class="bg-ocean-50/75 p-6 rounded-2xl border border-ocean-200 space-y-3.5">
                    <span class="inline-flex w-10 h-10 rounded-2xl bg-ocean-600 text-white font-display font-bold text-lg items-center justify-center">2</span>
                    <h3 class="font-display text-lg font-bold text-ocean-900">Verifikasi &amp; Penugasan</h3>
                    <p class="text-sm text-ink-muted leading-relaxed">
                        Pembayaran diverifikasi secara otomatis. Mitra ART menerima jadwal penugasan dan bersiap menuju lokasi Anda.
                    </p>
                </div>

                <div class="bg-ocean-50/75 p-6 rounded-2xl border border-ocean-200 space-y-3.5">
                    <span class="inline-flex w-10 h-10 rounded-2xl bg-ocean-600 text-white font-display font-bold text-lg items-center justify-center">3</span>
                    <h3 class="font-display text-lg font-bold text-ocean-900">Mitra Bertugas &amp; Evaluasi</h3>
                    <p class="text-sm text-ink-muted leading-relaxed">
                        Mitra menyelesaikan pekerjaan kerumahtanggaan sesuai kesepakatan, sementara majikan memantau hasil kerja.
                    </p>
                </div>

                <div class="bg-sage-50 p-6 rounded-2xl border border-sage-200 space-y-3.5">
                    <span class="inline-flex w-10 h-10 rounded-2xl bg-sage-600 text-white font-display font-bold text-lg items-center justify-center">4</span>
                    <h3 class="font-display text-lg font-bold text-ocean-900">Konfirmasi &amp; Pencairan Hak</h3>
                    <p class="text-sm text-ink-muted leading-relaxed">
                        Setelah majikan mengonfirmasi selesai, dana diteruskan ke saldo mitra secara transparan dan tepat waktu.
                    </p>
                </div>
            </div>
        </section>

        <!-- BAGIAN 2: TIGA PILAR KEPERCAYAAN -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-8 rounded-3xl border-2 border-ocean-100 shadow-soft space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-ocean-100 text-ocean-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h3 class="font-display text-2xl font-bold text-ocean-900">Garansi Penggantian Mitra</h3>
                <p class="text-[15px] text-ink-muted leading-relaxed">
                    Apabila dalam 24 jam pertama kerja mitra berhalangan hadir mendesak atau kurang cocok, tim MyBantu siap mencarikan pengganti tanpa biaya tambahan.
                </p>
            </div>

            <div class="bg-white p-8 rounded-3xl border-2 border-ocean-100 shadow-soft space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-sage-100 text-sage-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="font-display text-2xl font-bold text-ocean-900">Verifikasi Dokumen Resmi</h3>
                <p class="text-[15px] text-ink-muted leading-relaxed">
                    Setiap pekerja melampirkan identitas kependudukan (NIK/KTP) dan kelengkapan pendukung agar keluarga Anda merasa tenang saat menerima layanan di rumah.
                </p>
            </div>

            <div class="bg-white p-8 rounded-3xl border-2 border-ocean-100 shadow-soft space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-ocean-100 text-ocean-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="font-display text-2xl font-bold text-ocean-900">Transparansi Tarif Jasa</h3>
                <p class="text-[15px] text-ink-muted leading-relaxed">
                    Tarif harian dan mingguan ditampilkan secara terbuka di setiap profil mitra sebelum Anda memesan, tanpa pungutan tersembunyi.
                </p>
            </div>
        </section>

        <!-- BAGIAN 3: AJAKAN BERGABUNG MITRA ART -->
        <section class="ocean-banner rounded-[32px] p-8 sm:p-12 text-white shadow-card">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                <div class="lg:col-span-7 space-y-4">
                    <span class="inline-block text-sm font-semibold bg-white/15 border border-white/25 px-3.5 py-1 rounded-full">Karir &amp; Kemitraan</span>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-white leading-snug">
                        Punya Keahlian Merawat Rumah? Bergabunglah Menjadi Mitra MyBantu.
                    </h2>
                    <p class="text-base text-ocean-100 leading-relaxed max-w-xl">
                        Atur jadwal harian maupun mingguan secara mandiri, dengan jaminan upah bersih 85% yang tersimpan aman melalui Rekber serta dukungan tim layanan kami.
                    </p>
                    <div class="pt-2 flex flex-wrap items-center gap-3">
                        <a href="{{ route('register.seller') }}"
                           class="inline-flex items-center justify-center bg-white hover:bg-ocean-50 text-ocean-800 font-semibold px-6 py-3.5 rounded-full text-[15px] shadow-soft transition-colors">
                            Daftar Mitra ART Sekarang
                        </a>
                        <a href="{{ route('product') }}"
                           class="inline-flex items-center justify-center text-[15px] font-semibold text-white hover:text-ocean-100 px-4 py-3 transition-colors">
                            Lihat Katalog Jabodetabek &rarr;
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-ocean-900">
                    <div class="bg-white p-5 rounded-2xl shadow-soft space-y-1">
                        <p class="font-display text-base font-bold text-ocean-900">Jaminan Upah Cair</p>
                        <p class="text-sm text-ink-muted leading-relaxed">Dana tersimpan aman di Rekber sebelum Anda mulai bertugas.</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl shadow-soft space-y-1">
                        <p class="font-display text-base font-bold text-ocean-900">Jadwal Fleksibel</p>
                        <p class="text-sm text-ink-muted leading-relaxed">Pilih layanan harian atau mingguan sesuai kesediaan Anda.</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl shadow-soft space-y-1">
                        <p class="font-display text-base font-bold text-ocean-900">Skema Transparan</p>
                        <p class="text-sm text-ink-muted leading-relaxed">85% upah bersih menjadi hak mitra tanpa potongan liar.</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl shadow-soft space-y-1">
                        <p class="font-display text-base font-bold text-ocean-900">Dukungan Tim CS</p>
                        <p class="text-sm text-ink-muted leading-relaxed">Pendampingan penuh bila terjadi kendala selama penugasan.</p>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>
@endsection
