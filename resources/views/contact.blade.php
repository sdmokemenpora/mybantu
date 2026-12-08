@extends('layouts.app')

@section('title', 'Pusat Bantuan & Kontak — MyBantu')

@section('content')
<div>

    <!-- RICH OCEAN-BLUE HEADER BANNER -->
    <section class="ocean-banner text-white py-14 sm:py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-3">
            <span class="inline-block text-sm font-semibold bg-white/15 border border-white/25 px-4 py-1.5 rounded-full">
                Pusat Bantuan &amp; Layanan Pelanggan
            </span>
            <h1 class="font-display text-3xl sm:text-5xl font-bold text-white leading-tight">
                Hubungi Tim Layanan MyBantu
            </h1>
            <p class="text-base sm:text-lg text-ocean-100 leading-relaxed max-w-2xl mx-auto">
                Punya pertanyaan seputar pemesanan di Jabodetabek, verifikasi berkas mitra, atau pencairan dana Rekening Bersama? Kami siap mendampingi Anda.
            </p>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-7 pb-10 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- KOLOM KIRI: Saluran Kontak Resmi -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-3xl p-7 sm:p-8 border-2 border-ocean-200/80 shadow-card space-y-6">
                    <h2 class="font-display text-2xl font-bold text-ocean-900">Saluran Kontak Resmi</h2>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4 p-4 rounded-2xl bg-ocean-50/75 border border-ocean-200/80">
                            <div class="w-11 h-11 rounded-2xl bg-ocean-600 text-white flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div class="text-sm">
                                <p class="font-semibold text-ocean-900 text-[15px]">Email Layanan Pelanggan</p>
                                <p class="text-ink-muted mt-0.5">bantuan@mybantu.id</p>
                                <p class="text-xs text-ink-subtle mt-1">Respon dalam 1x24 jam kerja</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 rounded-2xl bg-ocean-50/75 border border-ocean-200/80">
                            <div class="w-11 h-11 rounded-2xl bg-sage-600 text-white flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div class="text-sm">
                                <p class="font-semibold text-ocean-900 text-[15px]">WhatsApp Hotline</p>
                                <p class="text-ink-muted mt-0.5 tabular-nums">+62 812-9900-1122</p>
                                <p class="text-xs text-sage-700 font-semibold mt-1">Setiap hari, 08.00 – 21.00 WIB</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 rounded-2xl bg-ocean-50/75 border border-ocean-200/80">
                            <div class="w-11 h-11 rounded-2xl bg-ocean-600 text-white flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div class="text-sm">
                                <p class="font-semibold text-ocean-900 text-[15px]">Kantor Operasional</p>
                                <p class="text-ink-muted mt-0.5 leading-relaxed">Gedung MyBantu Tower Lt. 5, Jl. Sudirman No. 45, Jakarta Selatan</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-ocean-100/70 border border-ocean-200 space-y-1.5">
                        <p class="text-sm font-semibold text-ocean-900 flex items-center gap-2">
                            <svg class="w-4 h-4 text-ocean-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <span>Bantuan Mediasi Rekening Bersama</span>
                        </p>
                        <p class="text-sm text-ink-muted leading-relaxed">
                            Untuk kendala pesanan aktif atau penggantian mitra, sertakan <strong class="text-ocean-900 font-semibold">ID Transaksi</strong> Anda agar tim kami bisa membantu lebih cepat.
                        </p>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: Formulir Kirim Pesan -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-3xl p-7 sm:p-9 border-2 border-ocean-200/80 shadow-card space-y-6">
                    <div class="space-y-1">
                        <h2 class="font-display text-2xl sm:text-3xl font-bold text-ocean-900">Kirim Pesan atau Pertanyaan</h2>
                        <p class="text-[15px] text-ink-muted">Isi formulir di bawah ini dan tim kami akan menghubungi Anda kembali melalui email.</p>
                    </div>

                    @if ($errors->any())
                        <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl text-sm space-y-1">
                            <p class="font-semibold">Mohon periksa kembali isian formulir:</p>
                            <ul class="list-disc pl-5 space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                        @csrf

                        <div>
                            <label for="name" class="block text-sm font-medium text-ocean-900 mb-1.5">Nama Lengkap</label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name', Auth::check() ? Auth::user()->name : '') }}"
                                   placeholder="Masukkan nama lengkap Anda"
                                   class="w-full bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors"
                                   required>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-ocean-900 mb-1.5">Alamat Email Aktif</label>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}"
                                   placeholder="nama@email.com"
                                   class="w-full bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors"
                                   required>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-ocean-900 mb-1.5">Pesan atau Kendala</label>
                            <textarea name="message"
                                      id="message"
                                      rows="5"
                                      placeholder="Jelaskan pertanyaan atau kendala Anda secara singkat dan jelas (cantumkan ID Transaksi jika berkaitan dengan pesanan)"
                                      class="w-full bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors"
                                      required>{{ old('message') }}</textarea>
                        </div>

                        <div class="pt-1">
                            <button type="submit"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-ocean-600 hover:bg-ocean-700 text-white font-semibold py-3.5 px-8 rounded-full text-[15px] shadow-soft transition-colors">
                                <span>Kirim Pesan</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
