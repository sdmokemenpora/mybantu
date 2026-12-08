@extends('layouts.app')

@section('title', 'Pendaftaran Akun Majikan — MyBantu')

@section('content')
<div>

    <!-- RICH OCEAN-BLUE BANNER -->
    <section class="ocean-banner text-white py-12 sm:py-14">
        <div class="max-w-xl mx-auto px-4 text-center space-y-2">
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-white">Pendaftaran Akun Majikan</h1>
            <p class="text-base text-ocean-100">Buat akun untuk memesan Asisten Rumah Tangga terverifikasi di Jabodetabek dengan perlindungan Rekber.</p>
        </div>
    </section>

    <div class="max-w-xl mx-auto px-4 sm:px-0 -mt-7 pb-12 relative z-10">
        <div class="bg-white p-7 sm:p-10 rounded-3xl shadow-card border-2 border-ocean-200/80 space-y-6">

            @if (isset($errors) && $errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl text-sm space-y-1">
                    <p class="font-semibold">Mohon periksa kembali data berikut:</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="fullname" class="block text-sm font-medium text-ocean-900 mb-1.5">Nama Lengkap (Sesuai KTP)</label>
                    <input type="text" name="fullname" id="fullname" value="{{ old('fullname') }}" placeholder="Masukkan nama lengkap Anda" class="w-full bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors" required>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-ocean-900 mb-1.5">Alamat Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="nama@email.com" class="w-full bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors" required>
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-ocean-900 mb-1.5">Kata Sandi (Min. 6 Karakter)</label>
                        <input type="password" name="password" id="password" placeholder="Minimal 6 karakter" class="w-full bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nik" class="block text-sm font-medium text-ocean-900 mb-1.5">NIK (16 Digit)</label>
                        <input type="text" name="nik" id="nik" maxlength="16" value="{{ old('nik') }}" placeholder="3201xxxxxxxxxxxx" class="w-full bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle tabular-nums focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors" required>
                    </div>
                    <div>
                        <label for="phone_number" class="block text-sm font-medium text-ocean-900 mb-1.5">Nomor WhatsApp / HP</label>
                        <input type="tel" name="phone_number" id="phone_number" value="{{ old('phone_number') }}" placeholder="0812xxxxxxxx" class="w-full bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle tabular-nums focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-ocean-900 mb-2">Jenis Kelamin</label>
                        <div class="flex items-center gap-6 pt-1.5">
                            <label class="inline-flex items-center text-[15px] text-ocean-900 cursor-pointer">
                                <input type="radio" name="sex" value="Female" class="accent-ocean-600 mr-2 w-4 h-4" {{ old('sex') == 'Female' ? 'checked' : '' }} required>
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
                            <input type="text" name="birth_day" value="{{ old('birth_day') }}" placeholder="DD" maxlength="2" class="bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-xl p-3 text-sm text-center font-medium text-ocean-900 tabular-nums focus:outline-none focus:ring-2 focus:ring-ocean-500/20">
                            <input type="text" name="birth_month" value="{{ old('birth_month') }}" placeholder="MM" maxlength="2" class="bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-xl p-3 text-sm text-center font-medium text-ocean-900 tabular-nums focus:outline-none focus:ring-2 focus:ring-ocean-500/20">
                            <input type="text" name="birth_year" value="{{ old('birth_year') }}" placeholder="YYYY" maxlength="4" class="bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-xl p-3 text-sm text-center font-medium text-ocean-900 tabular-nums focus:outline-none focus:ring-2 focus:ring-ocean-500/20">
                        </div>
                    </div>
                </div>

                @php
                    $majikanJabodetabek = \App\Http\Controllers\WorkerController::jabodetabekFormHierarchy();
                    $majikanProvLabels = [
                        'DKI Jakarta' => 'DKI Jakarta (Jakarta Pusat, Barat, Timur, Selatan, Utara, Kep. Seribu)',
                        'Jawa Barat'  => 'Jawa Barat (Bogor, Depok, Bekasi)',
                        'Banten'      => 'Banten (Tangerang & Tangerang Selatan)',
                    ];
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="selectProvinsi" class="block text-sm font-medium text-ocean-900 mb-1.5">Provinsi Domisili <span class="text-rose-600">*</span></label>
                        <div class="relative">
                            <select name="provinsi" id="selectProvinsi" onchange="onProvinsiChange(this.value, 'selectKabupaten')" class="w-full appearance-none bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl pl-4 pr-10 py-3.5 text-[15px] font-medium text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20" required>
                                <option value="">-- Pilih Provinsi Jabodetabek --</option>
                                @foreach(array_keys($majikanJabodetabek) as $provName)
                                    <option value="{{ $provName }}" {{ old('provinsi') == $provName ? 'selected' : '' }}>{{ $majikanProvLabels[$provName] ?? $provName }}</option>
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
                            <select name="kabupaten" id="selectKabupaten" class="w-full appearance-none bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl pl-4 pr-10 py-3.5 text-[15px] font-medium text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20" required>
                                <option value="">-- Pilih Provinsi Dahulu --</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-ocean-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="alamat_lengkap" class="block text-sm font-medium text-ocean-900 mb-1.5">Alamat Lengkap Hunian</label>
                    <textarea name="alamat_lengkap" id="alamat_lengkap" rows="3" placeholder="Jalan, nomor rumah, RT/RW, kelurahan, kecamatan, dan patokan alamat" class="w-full bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3.5 text-[15px] text-ocean-900 placeholder-ink-subtle focus:outline-none focus:ring-2 focus:ring-ocean-500/20" required>{{ old('alamat_lengkap') }}</textarea>
                </div>

                <div class="pt-3">
                    <button type="submit" class="w-full bg-ocean-600 hover:bg-ocean-700 text-white font-semibold py-4 px-5 rounded-full text-[15px] shadow-soft transition-colors">
                        Daftar Akun Majikan
                    </button>
                </div>
            </form>

            <div class="pt-5 border-t border-ocean-100 flex flex-col sm:flex-row items-center justify-between text-sm text-ink-muted gap-2">
                <span>
                    Sudah punya akun?
                    <a href="{{ route('login', ['role' => 'user']) }}" class="font-semibold text-ocean-700 hover:text-ocean-900">Masuk Majikan</a>
                </span>
                <span>
                    Ingin bekerja?
                    <a href="{{ route('register.seller') }}" class="font-semibold text-sage-700 hover:text-sage-800">Gabung Mitra ART</a>
                </span>
            </div>

        </div>
    </div>

</div>

<script>
    const wilayahData = @json(collect(\App\Http\Controllers\WorkerController::jabodetabekFormHierarchy())->map(fn($kabs) => array_keys($kabs))->all());

    function onProvinsiChange(provinsiName, kabupatenElementId, selectedKabupaten = null) {
        const kabSelect = document.getElementById(kabupatenElementId);
        kabSelect.innerHTML = '<option value="">Pilih Kota / Kabupaten</option>';

        if (!provinsiName || !wilayahData[provinsiName]) return;

        wilayahData[provinsiName].forEach(kab => {
            const opt = document.createElement('option');
            opt.value = kab;
            opt.textContent = kab;
            if (selectedKabupaten && selectedKabupaten === kab) opt.selected = true;
            kabSelect.appendChild(opt);
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const initialProv = document.getElementById('selectProvinsi').value;
        const oldKab = @json(old('kabupaten'));
        if (initialProv) onProvinsiChange(initialProv, 'selectKabupaten', oldKab);
    });
</script>
@endsection
