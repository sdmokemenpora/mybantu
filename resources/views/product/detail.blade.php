@extends('layouts.app')

@section('title', $worker->fullname . ' — Profil Mitra ART MyBantu')

@section('content')
@php
    $isWorkerInactive = strtoupper($worker->status_worker ?? '') !== 'AKTIF';
    $admin = $adminContact ?? (\App\Models\Admin::where('status', 'AKTIF')->first() ?? \App\Models\Admin::first());
    $adminEmail = $admin?->email ?? 'admin@mybantu.id';
    $adminPhone = $admin?->phone_number ?? '081234567890';
    $cleanWa = preg_replace('/[^0-9]/', '', $adminPhone);
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
    $waMessage = "Halo Admin MyBantu, saya ingin mengajukan pengaktifan kembali status akun Mitra ART saya:\n- Nama: {$worker->fullname}\n- ID Mitra: #{$worker->id}\n- Email: {$worker->email}\nMohon bantuannya untuk mengaktifkan kembali akun saya. Terima kasih.";
    $mailSubject = "Pengajuan Pengaktifan Kembali Status Akun Mitra ART - {$worker->fullname} (#{$worker->id})";
    $mailBody = "Halo Admin MyBantu,%0D%0A%0D%0ASaya ingin mengajukan permohonan pengaktifan kembali status akun saya sebagai Mitra ART di platform MyBantu:%0D%0A- Nama Lengkap: {$worker->fullname}%0D%0A- ID Mitra: #{$worker->id}%0D%0A- Email Terdaftar: {$worker->email}%0D%0A- No. HP: {$worker->phone_number}%0D%0A%0D%0AMohon bantuannya untuk melakukan verifikasi dan mengaktifkan kembali status akun saya agar dapat menerima pesanan. Terima kasih.";
    $buyer = $buyer ?? (Auth::guard('web')->user() ?? Auth::user());
@endphp

<div>

    <!-- RICH OCEAN-BLUE PROFILE BANNER -->
    <section class="ocean-banner text-white py-10 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm text-ocean-100/90">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
                <span class="opacity-60">/</span>
                <a href="{{ route('product') }}" class="hover:text-white transition-colors">Cari ART</a>
                <span class="opacity-60">/</span>
                <span class="text-white font-semibold truncate">{{ $worker->fullname }}</span>
            </nav>

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-1.5">
                    <h1 class="font-display text-3xl sm:text-4xl font-bold text-white leading-tight">
                        {{ $worker->fullname }}
                    </h1>
                    <p class="text-base text-ocean-100 flex flex-wrap items-center gap-x-3 gap-y-1">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-ocean-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ !empty($worker->kecamatan) ? 'Kec. ' . $worker->kecamatan . ', ' : '' }}{{ $worker->kabupaten }}, {{ $worker->provinsi }}
                        </span>
                        <span class="opacity-60">·</span>
                        <span class="tabular-nums">ID Mitra #{{ str_pad($worker->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </p>
                </div>

                @if(($worker->status_data ?? '') === 'sudah terverifikasi')
                    <span class="inline-flex items-center gap-2 text-sm font-semibold bg-white text-sage-800 px-4 py-2 rounded-full shadow-soft self-start sm:self-auto">
                        <svg class="w-4 h-4 text-sage-600" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>KTP &amp; SKCK Terverifikasi</span>
                    </span>
                @endif
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        @if($isWorkerInactive)
            <div class="bg-rose-50 border-2 border-rose-200 rounded-3xl p-6 mb-8 space-y-4">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <span class="inline-block text-xs font-semibold uppercase tracking-wider bg-rose-600 text-white px-3 py-0.5 rounded-full">Status Nonaktif</span>
                        <h2 class="font-display text-xl font-bold text-ocean-900">
                            Mitra ART Ini Sedang Tidak Menerima Pesanan
                        </h2>
                        <p class="text-sm text-ink-muted leading-relaxed">
                            Profil mitra saat ini berstatus nonaktif. Apabila ini adalah akun Anda, silakan hubungi Administrator MyBantu untuk pengaktifan kembali:
                        </p>
                    </div>
                </div>

                <div class="pt-3 border-t border-rose-200 flex flex-col sm:flex-row gap-3">
                    <a href="https://wa.me/{{ $cleanWa }}?text={{ urlencode($waMessage) }}"
                       target="_blank"
                       class="flex-1 inline-flex items-center justify-center gap-2 bg-sage-600 hover:bg-sage-700 text-white text-sm font-semibold px-5 py-3 rounded-2xl transition-colors">
                        WhatsApp Admin ({{ $adminPhone }})
                    </a>
                    <a href="mailto:{{ $adminEmail }}?subject={{ rawurlencode($mailSubject) }}&body={{ $mailBody }}"
                       class="flex-1 inline-flex items-center justify-center gap-2 bg-ocean-600 hover:bg-ocean-700 text-white text-sm font-semibold px-5 py-3 rounded-2xl transition-colors">
                        Email Admin ({{ $adminEmail }})
                    </a>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

            <!-- KOLOM KIRI: Foto, Kredensial, Deskripsi & Ulasan -->
            <div class="lg:col-span-7 space-y-7">

                <div class="bg-white rounded-3xl p-5 sm:p-6 border-2 border-ocean-100 shadow-soft space-y-5">
                    <div class="relative bg-ocean-50 rounded-2xl overflow-hidden h-80 sm:h-[430px] flex items-center justify-center border border-ocean-100">
                        @if(!empty($worker->foto_path))
                            <img src="{{ asset('storage/' . $worker->foto_path) }}"
                                 alt="{{ $worker->fullname }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="flex flex-col items-center justify-center text-ink-subtle">
                                <svg class="w-16 h-16 mb-2 text-ocean-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span class="text-sm font-medium">Foto Profil Resmi</span>
                            </div>
                        @endif
                    </div>

                    <!-- Grid Kredensial -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5 text-sm">
                        <div class="bg-ocean-50/70 p-4 rounded-2xl border border-ocean-100">
                            <span class="text-ink-subtle block text-xs">Jenis Kelamin</span>
                            <span class="font-semibold text-ocean-900 mt-1 block">{{ $worker->sex ?? 'Perempuan' }}</span>
                        </div>
                        <div class="bg-ocean-50/70 p-4 rounded-2xl border border-ocean-100">
                            <span class="text-ink-subtle block text-xs">Domisili</span>
                            <span class="font-semibold text-ocean-900 mt-1 block truncate">{{ $worker->kabupaten }}</span>
                        </div>
                        <div class="bg-ocean-50/70 p-4 rounded-2xl border border-ocean-100">
                            <span class="text-ink-subtle block text-xs">Status Mitra</span>
                            @if($isWorkerInactive)
                                <span class="font-semibold text-rose-700 mt-1 block">Nonaktif</span>
                            @else
                                <span class="font-semibold text-sage-700 mt-1 block">Aktif</span>
                            @endif
                        </div>
                        <div class="bg-ocean-50/70 p-4 rounded-2xl border border-ocean-100">
                            <span class="text-ink-subtle block text-xs">Penilaian</span>
                            <span class="font-semibold text-ocean-900 mt-1 inline-flex items-center gap-1 tabular-nums">
                                <svg class="w-4 h-4 text-amber-500 fill-amber-500" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                {{ $avgRating > 0 ? number_format($avgRating, 1) : '5.0' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi Mitra -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-ocean-100 shadow-soft space-y-4">
                    <h2 class="font-display text-2xl font-bold text-ocean-900">Tentang Mitra ART</h2>
                    <p class="text-[15px] text-ink-muted leading-relaxed whitespace-pre-line">
                        {{ $worker->description ?? $worker->deskripsi ?? 'Halo, saya ' . $worker->fullname . ', mitra Asisten Rumah Tangga resmi di MyBantu untuk area ' . $worker->kabupaten . ', ' . $worker->provinsi . '. Saya siap membantu kebutuhan rumah tangga keluarga Anda mulai dari kebersihan ruang, merapikan rumah, mencuci, hingga pekerjaan harian lainnya secara teliti dan ramah.' }}
                    </p>

                    <div class="pt-4 border-t border-ocean-100 flex flex-wrap gap-2.5 text-sm font-medium">
                        <span class="inline-flex items-center gap-1.5 bg-ocean-50 text-ocean-800 border border-ocean-200 px-3.5 py-1.5 rounded-full">
                            <svg class="w-4 h-4 text-ocean-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Rekber Resmi MyBantu
                        </span>
                        <span class="inline-flex items-center gap-1.5 bg-sage-50 text-sage-800 border border-sage-200 px-3.5 py-1.5 rounded-full">
                            <svg class="w-4 h-4 text-sage-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Lolos Verifikasi Berkas
                        </span>
                        <span class="inline-flex items-center gap-1.5 bg-ocean-50 text-ocean-800 border border-ocean-200 px-3.5 py-1.5 rounded-full">
                            <svg class="w-4 h-4 text-ocean-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Siap Kerja Sesuai Jadwal
                        </span>
                    </div>
                </div>

                <!-- Ulasan Majikan -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-ocean-100 shadow-soft space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-ocean-100">
                        <div>
                            <h2 class="font-display text-2xl font-bold text-ocean-900">Ulasan Keluarga &amp; Majikan</h2>
                            <p class="text-sm text-ink-muted mt-0.5">Pengalaman keluarga yang telah memakai jasa {{ $worker->fullname }}</p>
                        </div>
                        <div class="inline-flex items-center gap-1.5 bg-ocean-50 border border-ocean-200 px-4 py-1.5 rounded-full self-start sm:self-auto tabular-nums">
                            <svg class="w-4 h-4 text-amber-500 fill-amber-500" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span class="font-bold text-ocean-900 text-sm">{{ $avgRating > 0 ? number_format($avgRating, 1) : '5.0' }}</span>
                            <span class="text-xs text-ink-subtle">({{ $reviews->count() }} ulasan)</span>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @forelse($reviews ?? [] as $rev)
                            <div class="p-5 rounded-2xl bg-ocean-50/60 border border-ocean-100 space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-3">
                                        <span class="w-9 h-9 rounded-full bg-ocean-600 text-white flex items-center justify-center font-semibold text-sm">
                                            {{ strtoupper(substr($rev->user->name ?? 'M', 0, 1)) }}
                                        </span>
                                        <div>
                                            <p class="text-[15px] font-semibold text-ocean-900">{{ $rev->user->name ?? 'Pengguna MyBantu' }}</p>
                                            <p class="text-xs text-ink-subtle">{{ optional($rev->created_at)->format('d F Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-0.5 text-amber-500 text-sm">
                                        @for($i = 1; $i <= 5; $i++)
                                            <span>{{ $i <= ($rev->rating ?? 5) ? '★' : '☆' }}</span>
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-[15px] text-ink-muted leading-relaxed">
                                    “{{ $rev->review ?? $rev->ulasan ?? 'Pekerja rapi, ramah, dan menyelesaikan pekerjaan rumah tepat waktu.' }}”
                                </p>
                            </div>
                        @empty
                            <div class="text-center py-8 px-4 text-sm text-ink-muted bg-ocean-50/50 rounded-2xl border border-dashed border-ocean-200">
                                Belum ada ulasan untuk mitra ini. Jadilah keluarga pertama yang berbagi pengalaman setelah menyelesaikan pesanan.
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

            <!-- KOLOM KANAN: Form Pemesanan Sticky -->
            <div class="lg:col-span-5 lg:sticky lg:top-24">
                <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-ocean-200/90 shadow-card space-y-6">

                    <!-- Highlight Tarif -->
                    <div class="bg-ocean-50 border-2 border-ocean-200 rounded-2xl p-5 flex items-center justify-between gap-3">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-ocean-700 block">Tarif Layanan</span>
                            <div class="font-display text-3xl font-bold text-ocean-900 mt-0.5 tabular-nums" id="display_harga">
                                Rp {{ number_format($defaultPrice, 0, ',', '.') }}
                            </div>
                        </div>
                        <span class="text-xs font-semibold text-sage-800 bg-white border border-sage-200 px-3.5 py-1.5 rounded-full">
                            Garansi Rekber
                        </span>
                    </div>

                    @if($isWorkerInactive)
                        <div class="bg-rose-50 border border-rose-200 rounded-2xl p-5 space-y-4 text-center">
                            <h3 class="font-display text-lg font-bold text-ocean-900">Pemesanan Belum Tersedia</h3>
                            <p class="text-sm text-ink-muted leading-relaxed">
                                Mitra ART ini sedang berstatus nonaktif sehingga belum dapat menerima pesanan baru.
                            </p>
                            <div class="pt-3 border-t border-rose-200 flex flex-col gap-2.5">
                                <a href="https://wa.me/{{ $cleanWa }}?text={{ urlencode($waMessage) }}" target="_blank" class="inline-flex items-center justify-center bg-sage-600 hover:bg-sage-700 text-white text-sm font-semibold px-4 py-3 rounded-xl transition-colors">
                                    WhatsApp Admin ({{ $adminPhone }})
                                </a>
                                <a href="mailto:{{ $adminEmail }}?subject={{ rawurlencode($mailSubject) }}&body={{ $mailBody }}" class="inline-flex items-center justify-center bg-ocean-600 hover:bg-ocean-700 text-white text-sm font-semibold px-4 py-3 rounded-xl transition-colors">
                                    Email Admin ({{ $adminEmail }})
                                </a>
                            </div>
                        </div>
                    @else
                        <form id="orderForm" action="{{ route('order.store', $worker->id) }}" method="POST" class="space-y-4" onkeydown="if(event.key === 'Enter' && event.target.tagName !== 'TEXTAREA') { event.preventDefault(); return false; }">
                            @csrf
                            <input type="hidden" name="harga_satuan" id="harga_satuan" value="{{ $defaultPrice }}">

                            <div>
                                <label for="tipe_pekerjaan" class="block text-sm font-medium text-ocean-900 mb-1.5">
                                    Pilihan Tipe Pekerjaan
                                </label>
                                <div class="relative">
                                    <select name="tipe_pekerjaan"
                                            id="tipe_pekerjaan"
                                            onchange="onTipePekerjaanChange()"
                                            class="w-full appearance-none bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl pl-4 pr-10 py-3 text-[15px] font-medium text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors">
                                        @if(isset($prices) && $prices->count() > 0)
                                            @foreach($prices as $price)
                                                <option value="{{ $price->tipe_pekerjaan }}"
                                                        data-harga="{{ $price->harga }}"
                                                        {{ ($firstPriceRow && $firstPriceRow->id == $price->id) ? 'selected' : '' }}>
                                                    {{ $price->tipe_pekerjaan }} — Rp {{ number_format($price->harga, 0, ',', '.') }}
                                                </option>
                                            @endforeach
                                        @else
                                            <option value="Harian" data-harga="120000">Harian — Rp 120.000</option>
                                            <option value="Mingguan" data-harga="750000">Mingguan — Rp 750.000</option>
                                        @endif
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-ocean-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div>
                                    <label for="lama_pekerjaan" class="block text-sm font-medium text-ocean-900 mb-1.5">Jumlah Durasi</label>
                                    <div class="relative">
                                        <input type="number"
                                               name="jumlah_qty"
                                               id="lama_pekerjaan"
                                               value="1"
                                               min="1"
                                               oninput="updateKalkulasiTanggal()"
                                               class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-2xl pl-4 pr-16 py-3 text-[15px] font-medium text-ocean-900 tabular-nums focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors"
                                               required>
                                        <span class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-xs font-semibold text-ocean-700 pointer-events-none" id="qty_unit_label">Hari</span>
                                    </div>
                                </div>

                                <div>
                                    <label for="mulai_bekerja_iso" class="block text-sm font-medium text-ocean-900 mb-1.5">Mulai Bekerja</label>
                                    <input type="date"
                                           name="tanggal_mulai"
                                           id="mulai_bekerja_iso"
                                           onchange="updateKalkulasiTanggal()"
                                           min="{{ date('Y-m-d') }}"
                                           value="{{ date('Y-m-d') }}"
                                           class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-2xl px-3.5 py-3 text-[15px] font-medium text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors"
                                           required>
                                </div>
                            </div>

                            <div>
                                <label for="selesai_bekerja_display" class="block text-sm font-medium text-ink-subtle mb-1.5">Perkiraan Selesai Bekerja</label>
                                <input type="text"
                                       id="selesai_bekerja_display"
                                       readonly
                                       class="w-full bg-ocean-50 border border-ocean-200 text-ocean-900 font-semibold rounded-2xl px-4 py-3 text-sm cursor-not-allowed tabular-nums"
                                       placeholder="Menghitung estimasi selesai...">
                                <input type="hidden" name="selesai_bekerja" id="selesai_bekerja">
                            </div>

                            <!-- Lokasi & Kontak -->
                            <div class="pt-4 border-t border-ocean-100 space-y-3.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-semibold text-ocean-900">Lokasi &amp; Kontak Penugasan</span>
                                    @if($buyer)
                                        <button type="button"
                                                onclick="resetToProfileAddress()"
                                                class="text-xs text-ocean-600 hover:text-ocean-800 font-semibold inline-flex items-center gap-1 transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                            <span>Reset ke profil</span>
                                        </button>
                                    @endif
                                </div>

                                @if($buyer)
                                    <p class="text-xs text-ocean-800 bg-ocean-50 border border-ocean-200 rounded-2xl px-3.5 py-2.5 leading-relaxed">
                                        Terisi otomatis dari profil Anda. Anda dapat langsung mengubah jika penugasan berada di alamat lain.
                                    </p>
                                @endif

                                <div>
                                    <label for="no_hp" class="block text-xs font-medium text-ink-muted mb-1">No. Handphone / WhatsApp</label>
                                    <input type="text"
                                           name="no_hp"
                                           id="no_hp"
                                           value="{{ old('no_hp', $buyer?->phone_number ?? '') }}"
                                           placeholder="0812xxxxxxxx"
                                           class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-xl px-4 py-2.5 text-sm text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors"
                                           required>
                                </div>

                                <div class="grid grid-cols-2 gap-2.5">
                                    <div>
                                        <label for="provinsi" class="block text-xs font-medium text-ink-muted mb-1">Provinsi</label>
                                        <input type="text" name="provinsi" id="provinsi" value="{{ old('provinsi', $buyer?->provinsi ?? '') }}" placeholder="DKI Jakarta / Jawa Barat" class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-xl px-3.5 py-2.5 text-sm text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors" required>
                                    </div>
                                    <div>
                                        <label for="kabupaten" class="block text-xs font-medium text-ink-muted mb-1">Kota / Kabupaten</label>
                                        <input type="text" name="kabupaten" id="kabupaten" value="{{ old('kabupaten', $buyer?->kabupaten ?? '') }}" placeholder="Jakarta Selatan / Depok" class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-xl px-3.5 py-2.5 text-sm text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors" required>
                                    </div>
                                </div>

                                <div>
                                    <label for="alamat_pemesan" class="block text-xs font-medium text-ink-muted mb-1">Alamat Lengkap Penugasan</label>
                                    <textarea name="alamat_pemesan" id="alamat_pemesan" rows="2" placeholder="Nama jalan, nomor rumah, RT/RW, patokan" class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-xl px-3.5 py-2.5 text-sm text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors" required>{{ old('alamat_pemesan', $buyer?->alamat_lengkap ?? '') }}</textarea>
                                </div>
                            </div>

                            <!-- Ringkasan Total -->
                            <div class="pt-4 border-t border-ocean-100 space-y-2 text-sm tabular-nums">
                                <div class="flex justify-between text-ink-muted">
                                    <span>Subtotal (<span id="summary_calc_text">1 x Tarif</span>)</span>
                                    <span class="font-semibold text-ocean-900" id="summary_subtotal">Rp 0</span>
                                </div>
                                <div class="flex justify-between text-ink-muted">
                                    <span>Perlindungan Rekber</span>
                                    <span class="font-semibold text-sage-700">Gratis</span>
                                </div>
                                <div class="flex justify-between items-baseline text-base font-bold text-ocean-900 pt-2.5 border-t border-ocean-100">
                                    <span>Estimasi Total</span>
                                    <span class="font-display text-2xl text-ocean-700" id="summary_total">Rp 0</span>
                                </div>
                            </div>

                            <div class="pt-2">
                                @auth
                                    <button type="submit" id="btnOrderSubmit" class="w-full bg-ocean-600 hover:bg-ocean-700 text-white font-semibold py-4 px-6 rounded-full text-[15px] shadow-soft transition-colors flex items-center justify-center gap-2">
                                        <span>Buat Pesanan Sekarang</span>
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </button>
                                @else
                                    <a href="{{ route('login') }}" class="block w-full text-center bg-ocean-700 hover:bg-ocean-800 text-white font-semibold py-4 px-6 rounded-full text-[15px] shadow-soft transition-colors">
                                        Masuk untuk Memesan
                                    </a>
                                @endauth
                            </div>
                        </form>
                    @endif

                    <div class="p-4 bg-ocean-50/80 rounded-2xl border border-ocean-200 flex items-start gap-2.5 text-xs text-ink-muted leading-relaxed">
                        <svg class="w-4 h-4 text-ocean-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <span>Pembayaran disimpan aman di Rekening Bersama MyBantu dan baru diteruskan kepada mitra setelah pekerjaan Anda konfirmasi selesai.</span>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

<!-- JavaScript Kalkulasi Dinamis -->
<script>
    function onTipePekerjaanChange() {
        const select = document.getElementById('tipe_pekerjaan');
        if (!select || select.selectedIndex === -1) return;

        const selectedOption = select.options[select.selectedIndex];
        const harga = parseFloat(selectedOption.getAttribute('data-harga')) || 0;

        document.getElementById('harga_satuan').value = harga;
        document.getElementById('display_harga').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(harga);

        const isMingguan = select.value.toLowerCase().includes('mingguan');
        document.getElementById('qty_unit_label').innerText = isMingguan ? 'Minggu' : 'Hari';

        updateKalkulasiTanggal();
    }

    function updateKalkulasiTanggal() {
        const select = document.getElementById('tipe_pekerjaan');
        const tipe = select ? select.value : 'Harian';
        const qty = parseInt(document.getElementById('lama_pekerjaan').value) || 1;
        const startDateInput = document.getElementById('mulai_bekerja_iso').value;
        const hargaSatuan = parseFloat(document.getElementById('harga_satuan').value) || 0;

        const displayInput = document.getElementById('selesai_bekerja_display');
        const hiddenInput = document.getElementById('selesai_bekerja');

        const totalHarga = hargaSatuan * qty;
        const formattedTotal = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalHarga);

        document.getElementById('summary_calc_text').innerText = `${qty} x Rp ` + new Intl.NumberFormat('id-ID').format(hargaSatuan);
        document.getElementById('summary_subtotal').innerText = formattedTotal;
        document.getElementById('summary_total').innerText = formattedTotal;

        if (!startDateInput) {
            displayInput.value = 'Pilih tanggal mulai bekerja';
            hiddenInput.value = '';
            return;
        }

        const isMingguan = tipe.toLowerCase().includes('mingguan');
        const totalHari = qty * (isMingguan ? 7 : 1);

        const startDate = new Date(startDateInput);
        const endDate = new Date(startDate);
        endDate.setDate(startDate.getDate() + (totalHari - 1));

        const day = String(endDate.getDate()).padStart(2, '0');
        const month = String(endDate.getMonth() + 1).padStart(2, '0');
        const year = endDate.getFullYear();

        displayInput.value = `${day}/${month}/${year} (${totalHari} Hari Kerja)`;
        hiddenInput.value = endDate.toISOString().split('T')[0];
    }

    function resetToProfileAddress() {
        const defaultProfile = {
            no_hp: @json($buyer?->phone_number ?? ''),
            provinsi: @json($buyer?->provinsi ?? ''),
            kabupaten: @json($buyer?->kabupaten ?? ''),
            alamat: @json($buyer?->alamat_lengkap ?? '')
        };

        const hpEl = document.getElementById('no_hp');
        const provEl = document.getElementById('provinsi');
        const kabEl = document.getElementById('kabupaten');
        const alamatEl = document.getElementById('alamat_pemesan');

        if (hpEl) hpEl.value = defaultProfile.no_hp;
        if (provEl) provEl.value = defaultProfile.provinsi;
        if (kabEl) kabEl.value = defaultProfile.kabupaten;
        if (alamatEl) alamatEl.value = defaultProfile.alamat;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('orderForm');
        if (form) {
            form.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
                    e.preventDefault();
                    return false;
                }
            });
        }
        onTipePekerjaanChange();
    });
</script>
@endsection
