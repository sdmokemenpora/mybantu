@extends('layouts.app')

@section('title', 'Masuk Akun — MyBantu')

@section('content')
@php
    $activeRole = old('role', $role ?? 'user') === 'worker' ? 'worker' : 'user';
@endphp
<div class="py-10 sm:py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto bg-white rounded-[32px] shadow-card border-2 border-ocean-200/80 overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        <!-- KOLOM KIRI: VISUAL SHOWCASE DINAMIS (MAJIKAN <-> MITRA ART) -->
        <div class="lg:col-span-6 ocean-banner text-white p-8 sm:p-10 flex flex-col justify-between gap-7">
            <div class="space-y-5">
                <div class="inline-flex items-center gap-2.5 bg-white/15 border border-white/25 px-4 py-1.5 rounded-full text-sm font-semibold">
                    <span id="showcaseTag">Portal Keluarga &amp; Majikan</span>
                </div>

                <!-- Foto Dinamis 3D -->
                <div class="rounded-[24px] overflow-hidden border-4 border-white/25 shadow-xl aspect-[4/3] bg-ocean-800 relative">
                    <img id="loginShowcaseImg"
                         src="{{ $activeRole === 'worker' ? asset('images/mitra-art.jpg') : asset('images/keluarga-bahagia.jpg') }}"
                         alt="Ilustrasi MyBantu"
                         class="w-full h-full object-cover object-top transition-opacity duration-300">
                </div>

                <div class="space-y-2">
                    <h2 id="showcaseTitle" class="font-display text-2xl sm:text-3xl font-bold text-white leading-snug">
                        Keluarga Tenang, Rumah Selalu Terawat
                    </h2>
                    <p id="showcaseDesc" class="text-[15px] text-ocean-100 leading-relaxed">
                        Masuk untuk memantau jadwal ART harian maupun mingguan Anda serta nikmati perlindungan Rekening Bersama.
                    </p>
                </div>
            </div>

            <ul id="showcaseBullets" class="space-y-2.5 text-sm text-ocean-50 pt-4 border-t border-white/20">
                <li class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-ocean-200 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>Mitra ART Jabodetabek terverifikasi KTP &amp; SKCK</span>
                </li>
                <li class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-ocean-200 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>Dana aman 100% di Rekening Bersama MyBantu</span>
                </li>
                <li class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-ocean-200 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>Tarif transparan tanpa biaya tersembunyi</span>
                </li>
            </ul>
        </div>

        <!-- KOLOM KANAN: FORM MASUK -->
        <div class="lg:col-span-6 p-7 sm:p-11 flex flex-col justify-center space-y-6">

            <!-- Brand & Greeting -->
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2.5 mb-1">
                    <img src="{{ asset('images/logo-mybantu-icon.png') }}" alt="Logo MyBantu" class="h-9 w-auto object-contain">
                    <span class="font-display text-2xl font-bold text-ocean-900">My<span class="text-ocean-600">Bantu</span></span>
                </div>
                <h1 class="font-display text-3xl font-bold text-ocean-900">Selamat Datang Kembali</h1>
                <p class="text-[15px] text-ink-muted">Pilih jenis akun lalu masuk menggunakan email dan kata sandi Anda.</p>
            </div>

            <!-- ROLE SWITCHER -->
            <div class="grid grid-cols-2 p-1.5 bg-ocean-50 rounded-2xl border-2 border-ocean-100 text-sm font-semibold text-ink-muted" id="roleTabContainer">
                <button type="button"
                        id="tabUser"
                        onclick="switchRole('user')"
                        class="py-3 rounded-xl transition-all flex items-center justify-center {{ $activeRole !== 'worker' ? 'bg-ocean-600 text-white shadow-soft' : 'hover:text-ocean-900' }}">
                    Masuk Majikan
                </button>
                <button type="button"
                        id="tabWorker"
                        onclick="switchRole('worker')"
                        class="py-3 rounded-xl transition-all flex items-center justify-center {{ $activeRole === 'worker' ? 'bg-ocean-700 text-white shadow-soft' : 'hover:text-ocean-900' }}">
                    Masuk Mitra ART
                </button>
            </div>

            <!-- ERROR ALERT -->
            @if(isset($errors) && $errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-2xl text-sm font-medium flex items-start gap-2.5">
                    <svg class="w-5 h-5 text-rose-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="role" id="roleInput" value="{{ $activeRole }}">

                <div>
                    <label for="email" class="block text-sm font-medium text-ocean-900 mb-1.5">Alamat Email</label>
                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email') }}"
                           placeholder="nama@email.com"
                           class="w-full bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors"
                           required
                           autofocus>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-medium text-ocean-900">Kata Sandi</label>
                        <a href="{{ route('contact') }}" class="text-xs text-ocean-600 hover:text-ocean-800 font-semibold transition-colors">
                            Lupa kata sandi?
                        </a>
                    </div>
                    <input type="password"
                           name="password"
                           id="password"
                           placeholder="Masukkan kata sandi akun"
                           class="w-full bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors"
                           required>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            id="submitBtn"
                            class="w-full bg-ocean-600 hover:bg-ocean-700 text-white font-semibold py-4 px-5 rounded-full text-[15px] shadow-soft transition-colors flex items-center justify-center gap-2">
                        <span id="btnText">Masuk sebagai Majikan</span>
                    </button>
                </div>
            </form>

            <!-- FOOTER LINKS -->
            <div class="pt-5 border-t border-ocean-100 space-y-4">
                <p class="text-center text-sm text-ink-muted">Belum memiliki akun MyBantu?</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <a href="{{ route('register') }}"
                       class="text-center p-3.5 rounded-2xl bg-ocean-50 hover:bg-ocean-100 border border-ocean-200 transition-colors">
                        <span class="text-sm font-semibold text-ocean-900 block">Daftar Majikan</span>
                        <span class="text-xs text-ink-muted block mt-0.5">Pesan ART bergaransi</span>
                    </a>
                    <a href="{{ route('register.seller') }}"
                       class="text-center p-3.5 rounded-2xl bg-sage-50 hover:bg-sage-100 border border-sage-200 transition-colors">
                        <span class="text-sm font-semibold text-sage-800 block">Gabung Mitra ART</span>
                        <span class="text-xs text-ink-muted block mt-0.5">Upah bersih 85% cair</span>
                    </a>
                </div>

                <div class="text-center pt-1">
                    <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-subtle hover:text-ocean-800 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Masuk Portal Administrator</span>
                    </a>
                </div>
            </div>

        </div>

    </div>
</div>

<script>
    const loginShowcaseContent = {
        user: {
            img: @json(asset('images/keluarga-bahagia.jpg')),
            tag: 'Portal Keluarga & Majikan',
            title: 'Keluarga Tenang, Rumah Selalu Terawat',
            desc: 'Masuk untuk memantau jadwal ART harian maupun mingguan Anda serta nikmati perlindungan Rekening Bersama.',
            bullets: [
                'Mitra ART Jabodetabek terverifikasi KTP & SKCK',
                'Dana aman 100% di Rekening Bersama MyBantu',
                'Tarif transparan tanpa biaya tersembunyi'
            ]
        },
        worker: {
            img: @json(asset('images/mitra-art.jpg')),
            tag: 'Portal Mitra Asisten Rumah Tangga',
            title: 'Kelola Jadwal & Upah Bersih 85% dengan Mudah',
            desc: 'Masuk ke Panel Mitra ART untuk menerima pesanan di wilayah Jabodetabek, atur tarif, dan cairkan upah Anda.',
            bullets: [
                'Terima pesanan majikan terdekat di Jabodetabek',
                'Tentukan sendiri tarif harian & mingguan Anda',
                'Pencairan upah bersih 85% langsung ke bank / e-wallet'
            ]
        }
    };

    function switchRole(role) {
        const key = role === 'worker' ? 'worker' : 'user';
        const data = loginShowcaseContent[key];

        document.getElementById('roleInput').value = key;

        const tabUser = document.getElementById('tabUser');
        const tabWorker = document.getElementById('tabWorker');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');

        const img = document.getElementById('loginShowcaseImg');
        const tag = document.getElementById('showcaseTag');
        const title = document.getElementById('showcaseTitle');
        const desc = document.getElementById('showcaseDesc');
        const bullets = document.getElementById('showcaseBullets');

        if (img && img.src !== data.img) {
            img.style.opacity = '0.35';
            setTimeout(function () {
                img.src = data.img;
                img.style.opacity = '1';
            }, 130);
        }
        if (tag) tag.innerText = data.tag;
        if (title) title.innerText = data.title;
        if (desc) desc.innerText = data.desc;
        if (bullets) {
            bullets.innerHTML = data.bullets.map(function (text) {
                return `<li class="flex items-center gap-2.5"><svg class="w-4 h-4 text-ocean-200 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg><span>${text}</span></li>`;
            }).join('');
        }

        if (key === 'worker') {
            tabWorker.className = "py-3 rounded-xl transition-all flex items-center justify-center bg-ocean-700 text-white shadow-soft";
            tabUser.className = "py-3 rounded-xl transition-all flex items-center justify-center text-ink-muted hover:text-ocean-900";
            submitBtn.className = "w-full bg-ocean-700 hover:bg-ocean-800 text-white font-semibold py-4 px-5 rounded-full text-[15px] shadow-soft transition-colors flex items-center justify-center gap-2";
            btnText.innerText = "Masuk sebagai Mitra ART";
        } else {
            tabUser.className = "py-3 rounded-xl transition-all flex items-center justify-center bg-ocean-600 text-white shadow-soft";
            tabWorker.className = "py-3 rounded-xl transition-all flex items-center justify-center text-ink-muted hover:text-ocean-900";
            submitBtn.className = "w-full bg-ocean-600 hover:bg-ocean-700 text-white font-semibold py-4 px-5 rounded-full text-[15px] shadow-soft transition-colors flex items-center justify-center gap-2";
            btnText.innerText = "Masuk sebagai Majikan";
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const currentRole = document.getElementById('roleInput').value;
        switchRole(currentRole || 'user');
    });
</script>
@endsection
