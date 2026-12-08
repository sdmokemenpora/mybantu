@extends('layouts.app')

@section('title', 'Pendaftaran Mitra ART — MyBantu')

@section('content')
<div>

    <!-- RICH OCEAN-BLUE BANNER -->
    <section class="ocean-banner text-white py-12 sm:py-16">
        <div class="max-w-2xl mx-auto px-4 text-center space-y-3">
            <span class="inline-block text-sm font-semibold bg-white/15 border border-white/25 px-4 py-1.5 rounded-full">
                Kemitraan Resmi MyBantu
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-white leading-tight">
                Pendaftaran Mitra Asisten Rumah Tangga
            </h1>
            <p class="text-base text-ocean-100 leading-relaxed">
                Lengkapi profil dan wilayah tugas Anda. Setiap pesanan tercatat aman lewat Rekening Bersama dengan hak upah bersih 85%.
            </p>
        </div>
    </section>

    <div class="max-w-2xl mx-auto px-4 sm:px-0 -mt-7 pb-12 relative z-10">
        <div class="bg-white p-7 sm:p-11 rounded-3xl shadow-card border-2 border-ocean-200/80 space-y-8">

            @if (isset($errors) && $errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl text-sm space-y-1">
                    <p class="font-semibold">Mohon periksa kembali data pendaftaran:</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.seller') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                <!-- SECTION 1 -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3 pb-3 border-b border-ocean-100">
                        <span class="w-8 h-8 rounded-xl bg-ocean-600 text-white font-display font-bold text-sm flex items-center justify-center">1</span>
                        <h2 class="font-display text-xl font-bold text-ocean-900">Informasi Akun &amp; Kontak</h2>
                    </div>

                    <div>
                        <label for="fullname" class="block text-sm font-medium text-ocean-900 mb-1.5">Nama Lengkap (Sesuai KTP)</label>
                        <input type="text" name="fullname" id="fullname" value="{{ old('fullname') }}" placeholder="Masukkan nama lengkap sesuai KTP" class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle focus:outline-none focus:ring-2 focus:ring-ocean-500/20" required>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-sm font-medium text-ocean-900 mb-1.5">Alamat Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="nama@email.com" class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle focus:outline-none focus:ring-2 focus:ring-ocean-500/20" required>
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-ocean-900 mb-1.5">Kata Sandi Akun</label>
                            <input type="password" name="password" id="password" placeholder="Minimal 6 karakter" class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle focus:outline-none focus:ring-2 focus:ring-ocean-500/20" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nik" class="block text-sm font-medium text-ocean-900 mb-1.5">Nomor Induk Kependudukan (NIK)</label>
                            <input type="text" name="nik" id="nik" maxlength="16" value="{{ old('nik') }}" placeholder="16 digit nomor KTP" class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle tabular-nums focus:outline-none focus:ring-2 focus:ring-ocean-500/20" required>
                        </div>
                        <div>
                            <label for="phone_number" class="block text-sm font-medium text-ocean-900 mb-1.5">Nomor WhatsApp Aktif</label>
                            <input type="tel" name="phone_number" id="phone_number" value="{{ old('phone_number') }}" placeholder="0812xxxxxxxx" class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle tabular-nums focus:outline-none focus:ring-2 focus:ring-ocean-500/20" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-ocean-900 mb-2">Jenis Kelamin</label>
                            <div class="flex items-center gap-6 pt-1.5">
                                <label class="inline-flex items-center text-[15px] text-ocean-900 cursor-pointer">
                                    <input type="radio" name="sex" value="Female" class="accent-ocean-600 mr-2 w-4 h-4" {{ old('sex', 'Female') == 'Female' ? 'checked' : '' }} required>
                                    Perempuan
                                </label>
                                <label class="inline-flex items-center text-[15px] text-ocean-900 cursor-pointer">
                                    <input type="radio" name="sex" value="Male" class="accent-ocean-600 mr-2 w-4 h-4" {{ old('sex') == 'Male' ? 'checked' : '' }} required>
                                    Laki-laki
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-ocean-900 mb-1.5">Tanggal Lahir</label>
                            <div class="grid grid-cols-3 gap-2">
                                <input type="text" name="birth_day" value="{{ old('birth_day') }}" placeholder="DD" maxlength="2" class="bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-xl p-3 text-sm text-center font-medium text-ocean-900 tabular-nums">
                                <input type="text" name="birth_month" value="{{ old('birth_month') }}" placeholder="MM" maxlength="2" class="bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-xl p-3 text-sm text-center font-medium text-ocean-900 tabular-nums">
                                <input type="text" name="birth_year" value="{{ old('birth_year') }}" placeholder="YYYY" maxlength="4" class="bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-xl p-3 text-sm text-center font-medium text-ocean-900 tabular-nums">
                            </div>
                        </div>
                    </div>

                    <!-- KONTAK DARURAT VERIFIKASI KEAMANAN -->
                    <div class="bg-ocean-50/80 border border-ocean-200 rounded-2xl p-5 space-y-4">
                        <div class="space-y-1">
                            <h3 class="font-display text-base font-bold text-ocean-900">
                                Kontak Darurat Keluarga / Penjamin <span class="text-rose-600">*</span>
                            </h3>
                            <p class="text-xs text-ink-muted leading-relaxed">
                                Digunakan oleh tim verifikasi MyBantu untuk konfirmasi keamanan pendaftaran &amp; keadaan darurat. Nomor darurat harus aktif dan <strong>berbeda</strong> dari nomor WhatsApp utama Anda, serta dijaga kerahasiaannya dari publik.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="emergency_contact_name" class="block text-sm font-medium text-ocean-900 mb-1.5">Nama Lengkap Kontak Darurat <span class="text-rose-600">*</span></label>
                                <input type="text" name="emergency_contact_name" id="emergency_contact_name" value="{{ old('emergency_contact_name') }}" placeholder="Contoh: Siti Aminah" class="w-full bg-white border border-ocean-200 focus:border-ocean-600 rounded-2xl px-4 py-3 text-[15px] text-ocean-900 placeholder-ink-subtle focus:outline-none focus:ring-2 focus:ring-ocean-500/20" required>
                            </div>

                            <div>
                                <label for="emergency_contact_relation" class="block text-sm font-medium text-ocean-900 mb-1.5">Hubungan dengan Pendaftar <span class="text-rose-600">*</span></label>
                                <div class="relative">
                                    <select name="emergency_contact_relation" id="emergency_contact_relation" class="w-full appearance-none bg-white border border-ocean-200 focus:border-ocean-600 rounded-2xl pl-4 pr-10 py-3 text-[15px] font-medium text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20" required>
                                        <option value="">-- Pilih Hubungan --</option>
                                        @foreach(\App\Models\Worker::EMERGENCY_CONTACT_RELATIONS as $relation)
                                            <option value="{{ $relation }}" {{ old('emergency_contact_relation') === $relation ? 'selected' : '' }}>{{ $relation }}</option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-ocean-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="emergency_contact_phone" class="block text-sm font-medium text-ocean-900 mb-1.5">Nomor HP / WhatsApp Darurat <span class="text-rose-600">*</span></label>
                            <input type="tel" name="emergency_contact_phone" id="emergency_contact_phone" value="{{ old('emergency_contact_phone') }}" placeholder="0813xxxxxxxx (wajib berbeda dari nomor utama)" class="w-full bg-white border border-ocean-200 focus:border-ocean-600 rounded-2xl px-4 py-3 text-[15px] text-ocean-900 placeholder-ink-subtle tabular-nums focus:outline-none focus:ring-2 focus:ring-ocean-500/20" required>
                        </div>
                    </div>
                </div>

                <!-- SECTION 2 -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3 pb-3 border-b border-ocean-100">
                        <span class="w-8 h-8 rounded-xl bg-ocean-600 text-white font-display font-bold text-sm flex items-center justify-center">2</span>
                        <h2 class="font-display text-xl font-bold text-ocean-900">Foto Profil Resmi</h2>
                    </div>

                    <div class="bg-ocean-50/70 p-5 rounded-2xl border border-ocean-200 space-y-2">
                        <label for="foto" class="block text-sm font-semibold text-ocean-900">Unggah Foto Profil Asli <span class="text-rose-600">*</span></label>
                        <p class="text-sm text-ink-muted leading-relaxed">
                            Gunakan foto rapi dengan wajah jelas dan pencahayaan terang (format JPG atau PNG, maksimal 2MB).
                        </p>
                        <input type="file" name="foto" id="foto" class="w-full text-sm text-ink-muted file:mr-4 file:py-2.5 file:px-5 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-ocean-600 file:text-white hover:file:bg-ocean-700 file:cursor-pointer pt-1" accept="image/*" required>
                    </div>
                </div>

                <!-- SECTION 3 -->
                @php
                    $jabodetabekFormData = $jabodetabekForm ?? \App\Http\Controllers\WorkerController::jabodetabekFormHierarchy();
                    $provinsiLabels = [
                        'DKI Jakarta' => 'DKI Jakarta (Jakarta Pusat, Barat, Timur, Selatan, Utara, Kep. Seribu)',
                        'Jawa Barat'  => 'Jawa Barat (Bogor, Depok, Bekasi)',
                        'Banten'      => 'Banten (Tangerang & Tangerang Selatan)',
                    ];
                @endphp
                <div class="space-y-4">
                    <div class="flex items-center gap-3 pb-3 border-b border-ocean-100">
                        <span class="w-8 h-8 rounded-xl bg-ocean-600 text-white font-display font-bold text-sm flex items-center justify-center">3</span>
                        <h2 class="font-display text-xl font-bold text-ocean-900">Wilayah Domisili Jabodetabek &amp; Kesiapan Kerja</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="selectProvinsi" class="block text-sm font-medium text-ocean-900 mb-1.5">Provinsi Penugasan <span class="text-rose-600">*</span></label>
                            <div class="relative">
                                <select name="provinsi" id="selectProvinsi" onchange="onSellerProvinsiChange(this.value)" class="w-full appearance-none bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl pl-4 pr-10 py-3.5 text-[15px] font-medium text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20" required>
                                    <option value="">-- Pilih Provinsi Jabodetabek --</option>
                                    @foreach(array_keys($jabodetabekFormData) as $provName)
                                        <option value="{{ $provName }}" {{ old('provinsi') == $provName ? 'selected' : '' }}>
                                            {{ $provinsiLabels[$provName] ?? $provName }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-ocean-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="selectKabupaten" class="block text-sm font-medium text-ocean-900 mb-1.5">Kota / Kabupaten <span class="text-rose-600">*</span></label>
                            <div class="relative">
                                <select name="kabupaten" id="selectKabupaten" onchange="onSellerKabupatenChange(document.getElementById('selectProvinsi').value, this.value)" class="w-full appearance-none bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl pl-4 pr-10 py-3.5 text-[15px] font-medium text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20" required>
                                    <option value="">-- Pilih Provinsi Dahulu --</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-ocean-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="selectKecamatan" class="block text-sm font-medium text-ocean-900 mb-1.5">Kecamatan Domisili <span class="text-rose-600">*</span></label>
                        <div class="relative">
                            <select name="kecamatan" id="selectKecamatan" class="w-full appearance-none bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl pl-4 pr-10 py-3.5 text-[15px] font-medium text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20" required>
                                <option value="">-- Pilih Kota / Kabupaten Dahulu --</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-ocean-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                        <p class="text-xs text-ink-subtle mt-1">Pilih provinsi lalu kota/kabupaten untuk memunculkan daftar kecamatan di daerah Anda.</p>
                    </div>

                    <div>
                        <label for="alamat_lengkap" class="block text-sm font-medium text-ocean-900 mb-1.5">Alamat Tempat Tinggal Saat Ini <span class="text-rose-600">*</span></label>
                        <textarea name="alamat_lengkap" id="alamat_lengkap" rows="3" placeholder="Tuliskan alamat tempat tinggal lengkap Anda" class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle" required>{{ old('alamat_lengkap') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ocean-900 mb-2">Kesiapan Tipe Pekerjaan (pilih minimal satu)</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <label class="flex items-start gap-3 p-4 rounded-2xl border-2 border-ocean-200 bg-ocean-50/50 hover:bg-white hover:border-ocean-400 cursor-pointer transition-colors">
                                <input type="checkbox" name="tipe_pekerjaan[]" value="Harian" class="w-4 h-4 mt-1 accent-ocean-600 rounded" {{ (is_array(old('tipe_pekerjaan')) && in_array('Harian', old('tipe_pekerjaan'))) || !old('tipe_pekerjaan') ? 'checked' : '' }}>
                                <div>
                                    <span class="font-semibold text-ocean-900 text-[15px] block">Kerja Harian</span>
                                    <span class="text-xs text-ink-muted">Menerima pesanan 1 hari atau beberapa hari lepas</span>
                                </div>
                            </label>

                            <label class="flex items-start gap-3 p-4 rounded-2xl border-2 border-ocean-200 bg-ocean-50/50 hover:bg-white hover:border-ocean-400 cursor-pointer transition-colors">
                                <input type="checkbox" name="tipe_pekerjaan[]" value="Mingguan" class="w-4 h-4 mt-1 accent-ocean-600 rounded" {{ (is_array(old('tipe_pekerjaan')) && in_array('Mingguan', old('tipe_pekerjaan'))) ? 'checked' : '' }}>
                                <div>
                                    <span class="font-semibold text-ocean-900 text-[15px] block">Kerja Mingguan</span>
                                    <span class="text-xs text-ink-muted">Menerima pesanan durasi 7 hari atau kelipatannya</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- SECTION 4: SYARAT & KETENTUAN -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3 pb-3 border-b border-ocean-100">
                        <span class="w-8 h-8 rounded-xl bg-ocean-600 text-white font-display font-bold text-sm flex items-center justify-center">4</span>
                        <h2 class="font-display text-xl font-bold text-ocean-900">Syarat &amp; Ketentuan Kemitraan</h2>
                    </div>

                    <div class="bg-ocean-50/70 border border-ocean-200 rounded-2xl p-5 space-y-4 text-sm text-ink-muted leading-relaxed max-h-72 overflow-y-auto">
                        <p class="font-semibold text-ocean-900 text-[15px] pb-2.5 border-b border-ocean-200">
                            Integritas Kerja &amp; Kebijakan Perlindungan Hukum MyBantu
                        </p>

                        <div class="space-y-3.5">
                            <div class="bg-white p-4 rounded-xl border border-rose-200 space-y-1.5">
                                <p class="font-semibold text-rose-800">Pasal 1 — Larangan Tindak Pidana &amp; Sanksi Hukum</p>
                                <p class="text-xs sm:text-sm">
                                    Mitra ART dilarang keras melakukan segala bentuk pelanggaran hukum di lingkungan kerja majikan, termasuk pencurian, penggelapan barang/uang, kekerasan fisik maupun verbal, penipuan, perusakan properti, dan penyebaran privasi keluarga majikan.
                                </p>
                                <p class="text-xs sm:text-sm text-rose-800 font-medium bg-rose-50 p-3 rounded-lg border border-rose-200">
                                    Setiap indikasi tindak pidana akan dilaporkan oleh Manajemen MyBantu ke pihak Kepolisian (POLRI) sesuai ketentuan KUHP beserta penyerahan data identitas terdaftar dan pemblokiran akun permanen.
                                </p>
                            </div>

                            <div class="bg-white p-4 rounded-xl border border-sage-200 space-y-1.5">
                                <p class="font-semibold text-sage-800">Pasal 2 — Skema Upah Bersih 85% &amp; Biaya Layanan 15%</p>
                                <p class="text-xs sm:text-sm">
                                    Dari setiap transaksi yang berhasil diselesaikan, berlaku biaya operasional platform sebesar 15% untuk sistem Rekening Bersama, verifikasi data, dan dukungan layanan. Mitra menerima penuh 85% upah bersih ke rekening bank atau dompet digital pilihan tanpa potongan tersembunyi lainnya.
                                </p>
                            </div>

                            <div class="bg-white p-4 rounded-xl border border-ocean-200 space-y-1.5">
                                <p class="font-semibold text-ocean-900">Pasal 3 — Disiplin Jadwal &amp; Tanggung Jawab Tugas</p>
                                <p class="text-xs sm:text-sm">
                                    Mitra berkomitmen hadir tepat waktu sesuai pesanan yang telah disetujui, bekerja dengan jujur, menjaga kebersihan serta sopan santun, dan menyelesaikan tugas kerumahtanggaan dengan teliti.
                                </p>
                            </div>

                            <div class="bg-white p-4 rounded-xl border border-ocean-200 space-y-1.5">
                                <p class="font-semibold text-ocean-900">Pasal 4 — Transaksi Melalui Sistem Rekber Resmi</p>
                                <p class="text-xs sm:text-sm">
                                    Seluruh pembayaran upah dilakukan melalui sistem Rekber MyBantu untuk menjamin kepastian pembayaran. Mitra tidak diperkenankan meminta pembayaran tunai di luar sistem sebelum pekerjaan terverifikasi selesai.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-ocean-50 p-5 rounded-2xl border-2 border-ocean-300">
                        <label class="flex items-start gap-3.5 cursor-pointer">
                            <input type="checkbox" name="terms" id="checkTerms" value="1" {{ old('terms') ? 'checked' : '' }} class="w-5 h-5 mt-0.5 accent-ocean-600 rounded flex-shrink-0" required>
                            <div class="text-sm text-ink-muted leading-relaxed">
                                <span class="font-semibold text-ocean-900 block mb-0.5">
                                    Pernyataan Persetujuan Kemitraan <span class="text-rose-600">*</span>
                                </span>
                                <span>
                                    Saya telah membaca dan menyetujui seluruh Syarat &amp; Ketentuan Kemitraan di atas, termasuk pembagian upah bersih 85% (biaya layanan 15%) serta kesediaan diproses sesuai hukum yang berlaku apabila terjadi pelanggaran pidana selama bertugas.
                                </span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="pt-4 border-t border-ocean-100">
                    <button type="submit" class="w-full bg-ocean-600 hover:bg-ocean-700 text-white font-semibold py-4 px-6 rounded-full text-[15px] shadow-soft transition-colors">
                        Setujui Syarat &amp; Daftar Sebagai Mitra ART
                    </button>
                </div>
            </form>

            <div class="text-center text-sm text-ink-muted">
                <span>Sudah terdaftar sebagai mitra?</span>
                <a href="{{ route('login', ['role' => 'worker']) }}" class="font-semibold text-ocean-700 hover:text-ocean-900 ml-1">
                    Masuk ke Panel Mitra ART
                </a>
            </div>

        </div>
    </div>

</div>

<script>
    const jabodetabekHierarchy = @json($jabodetabekForm ?? \App\Http\Controllers\WorkerController::jabodetabekFormHierarchy());

    function onSellerProvinsiChange(provinsiName, selectedKabupaten = '', selectedKecamatan = '') {
        const kabSelect = document.getElementById('selectKabupaten');
        const kecSelect = document.getElementById('selectKecamatan');
        if (!kabSelect || !kecSelect) return;

        kabSelect.innerHTML = '';
        kecSelect.innerHTML = '<option value="">-- Pilih Kota / Kabupaten Dahulu --</option>';

        if (!provinsiName || !jabodetabekHierarchy[provinsiName]) {
            kabSelect.innerHTML = '<option value="">-- Pilih Provinsi Dahulu --</option>';
            return;
        }

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = '-- Pilih Kota / Kabupaten --';
        kabSelect.appendChild(placeholder);

        Object.keys(jabodetabekHierarchy[provinsiName]).forEach(function (kabName) {
            const opt = document.createElement('option');
            opt.value = kabName;
            opt.textContent = kabName;
            if (selectedKabupaten && selectedKabupaten.toLowerCase() === kabName.toLowerCase()) {
                opt.selected = true;
            }
            kabSelect.appendChild(opt);
        });

        if (selectedKabupaten) {
            onSellerKabupatenChange(provinsiName, selectedKabupaten, selectedKecamatan);
        }
    }

    function onSellerKabupatenChange(provinsiName, kabupatenName, selectedKecamatan = '') {
        const kecSelect = document.getElementById('selectKecamatan');
        if (!kecSelect) return;

        kecSelect.innerHTML = '';

        if (!provinsiName || !kabupatenName || !jabodetabekHierarchy[provinsiName] || !jabodetabekHierarchy[provinsiName][kabupatenName]) {
            kecSelect.innerHTML = '<option value="">-- Pilih Kota / Kabupaten Dahulu --</option>';
            return;
        }

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = '-- Pilih Kecamatan --';
        kecSelect.appendChild(placeholder);

        jabodetabekHierarchy[provinsiName][kabupatenName].forEach(function (kecName) {
            const opt = document.createElement('option');
            opt.value = kecName;
            opt.textContent = kecName;
            if (selectedKecamatan && selectedKecamatan.toLowerCase() === kecName.toLowerCase()) {
                opt.selected = true;
            }
            kecSelect.appendChild(opt);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const initialProv = document.getElementById('selectProvinsi').value;
        const oldKab = @json(old('kabupaten', ''));
        const oldKec = @json(old('kecamatan', ''));
        if (initialProv) {
            onSellerProvinsiChange(initialProv, oldKab, oldKec);
        }
    });
</script>
@endsection
