@extends('layouts.admin')

@section('title', 'Audit Kualitas SOP & Sanksi Bertingkat')
@section('page_title', 'Audit Kualitas SOP & Sanksi Mitra ART')

@section('content')
<div class="space-y-6 pt-2">

    <!-- METRIK RINGKAS -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Sesi SOP</span>
            <p class="text-3xl font-black text-slate-900 mt-1">{{ number_format($summary['total_sessions']) }}</p>
        </div>
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Sudah Diaudit</span>
            <p class="text-3xl font-black text-emerald-700 mt-1">{{ number_format($summary['audited_count']) }}</p>
        </div>
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Temuan Pelanggaran</span>
            <p class="text-3xl font-black text-rose-700 mt-1">{{ number_format($summary['violation_count']) }}</p>
        </div>
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Sanksi Aktif</span>
            <p class="text-3xl font-black text-amber-700 mt-1">{{ number_format($summary['active_sanctions']) }}</p>
        </div>
    </div>

    <!-- TOOLBAR AUDIT ACAK -->
    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Panel Audit Acak Kualitas Foto &amp; Checklist SOP</h2>
            <p class="text-xs text-slate-500">Periksa sampel acak laporan kerja ART untuk memastikan kualitas layanan &amp; kepatuhan privasi.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.sop-audits.index', ['random' => 1]) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-xs">
                Ambil 5 Sampel Audit Acak
            </a>
            @if($randomMode)
                <a href="{{ route('admin.sop-audits.index') }}"
                   class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs px-4 py-2.5 rounded-xl">
                    Tampilkan Semua
                </a>
            @endif
        </div>
    </div>

    <!-- DAFTAR SESI SOP UNTUK DIAUDIT -->
    <div class="space-y-4">
        @forelse($sessions as $session)
            @php
                $pct = $session->checklistCompletionPercent();
            @endphp
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-5">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold bg-slate-100 text-slate-800 px-2.5 py-1 rounded-lg">#{{ $session->id_transaksi }}</span>
                            <span class="text-xs font-bold bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full">
                                Level: {{ $session->worker->sop_level ?? 'Baru' }} ({{ $session->worker->sop_compliance_score ?? 0 }}%)
                            </span>
                            <span class="text-xs font-semibold text-slate-500">{{ $session->work_date->format('d M Y') }}</span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900">
                            Mitra: {{ $session->worker->fullname ?? 'ART #' . $session->worker_id }} ·
                            Majikan: {{ $session->user->name ?? 'User #' . $session->user_id }}
                        </h3>
                        <p class="text-xs text-slate-500">
                            Check-in: {{ optional($session->checked_in_at)->format('H:i') ?? '-' }} ·
                            Check-out: {{ optional($session->checked_out_at)->format('H:i') ?? '-' }} ·
                            Checklist: <strong>{{ $pct }}%</strong> ·
                            Bukti Kamera: <strong>{{ $session->evidences->count() }}</strong>
                        </p>
                    </div>

                    @if($session->audits->isNotEmpty())
                        @php $lastAudit = $session->audits->first(); @endphp
                        <span class="text-xs font-bold uppercase px-3 py-1.5 rounded-full self-start {{ $lastAudit->result === 'pass' ? 'bg-emerald-100 text-emerald-800' : ($lastAudit->result === 'violation' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                            Audit Terakhir: {{ $lastAudit->result }}
                        </span>
                    @endif
                </div>

                <!-- Preview Bukti Foto -->
                @if($session->evidences->isNotEmpty())
                    <div class="flex flex-wrap gap-2.5">
                        @foreach($session->evidences->take(6) as $ev)
                            @if(!$ev->isPurged() && $ev->media_type === 'photo')
                                <a href="{{ route('sop.evidence.show', $ev->id) }}" target="_blank" class="block text-center">
                                    <img src="{{ route('sop.evidence.show', $ev->id) }}" alt="{{ $ev->area_label }}" class="w-24 h-20 object-cover rounded-xl border border-slate-200">
                                    <span class="block text-[10px] font-semibold text-slate-500 mt-0.5">{{ strtoupper($ev->phase) }} · {{ $ev->area_label }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <!-- Form Catat Hasil Audit -->
                    <form action="{{ route('admin.sop-audits.store', $session->id) }}" method="POST" class="bg-slate-50 rounded-2xl p-4 space-y-3 border border-slate-200/70">
                        @csrf
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Penilaian Audit Kualitas</p>
                        <div class="grid grid-cols-3 gap-2">
                            <select name="result" class="bg-white border border-slate-200 rounded-xl px-2.5 py-2 text-xs font-semibold">
                                <option value="pass">Lulus (Pass)</option>
                                <option value="needs_coaching">Perlu Pembinaan</option>
                                <option value="violation">Pelanggaran SOP</option>
                            </select>
                            <select name="photo_quality_score" class="bg-white border border-slate-200 rounded-xl px-2.5 py-2 text-xs">
                                @for($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}">Foto: {{ $i }}/5</option>
                                @endfor
                            </select>
                            <select name="checklist_accuracy_score" class="bg-white border border-slate-200 rounded-xl px-2.5 py-2 text-xs">
                                @for($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}">Checklist: {{ $i }}/5</option>
                                @endfor
                            </select>
                        </div>
                        <input type="text" name="notes" placeholder="Catatan audit admin (opsional)..." class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs px-4 py-2 rounded-xl cursor-pointer">
                            Simpan Hasil Audit
                        </button>
                    </form>

                    <!-- Form Sanksi Bertingkat -->
                    @if($session->worker)
                        <form action="{{ route('admin.sop-audits.sanction', $session->worker->id) }}" method="POST" class="bg-rose-50/50 rounded-2xl p-4 space-y-3 border border-rose-200/70">
                            @csrf
                            <p class="text-xs font-bold uppercase tracking-wider text-rose-700">Sanksi Bertingkat Mitra</p>
                            <div class="grid grid-cols-2 gap-2">
                                <select name="level" class="bg-white border border-rose-200 rounded-xl px-2.5 py-2 text-xs font-semibold">
                                    <option value="peringatan">1. Peringatan Tertulis</option>
                                    <option value="suspend">2. Suspend Sementara</option>
                                    <option value="blokir">3. Blokir Permanen (Nonaktif)</option>
                                </select>
                                <input type="number" name="suspend_days" value="7" min="1" max="90" placeholder="Hari suspend" class="bg-white border border-rose-200 rounded-xl px-2.5 py-2 text-xs">
                            </div>
                            <input type="text" name="reason" required placeholder="Alasan pelanggaran kode etik / SOP..." class="w-full bg-white border border-rose-200 rounded-xl px-3 py-2 text-xs">
                            <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs px-4 py-2 rounded-xl cursor-pointer">
                                Terapkan Sanksi
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl p-10 text-center border border-slate-200/80 text-slate-500 text-sm">
                Belum ada sesi SOP selesai yang tersedia untuk diaudit.
            </div>
        @endforelse
    </div>

    @if(!$randomMode && method_exists($sessions, 'links'))
        <div>{{ $sessions->links() }}</div>
    @endif

    <!-- RIWAYAT SANKSI TERBARU -->
    @if($recentSanctions->isNotEmpty())
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-3">
            <h3 class="text-base font-bold text-slate-900">Riwayat Sanksi Bertingkat Terbaru</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-slate-400 uppercase border-b border-slate-100">
                        <tr>
                            <th class="py-2 pr-4">Mitra ART</th>
                            <th class="py-2 pr-4">Tingkat</th>
                            <th class="py-2 pr-4">Alasan</th>
                            <th class="py-2 pr-4">Berlaku Hingga</th>
                            <th class="py-2">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($recentSanctions as $sc)
                            <tr>
                                <td class="py-2.5 pr-4 font-bold text-slate-800">{{ $sc->worker->fullname ?? '-' }}</td>
                                <td class="py-2.5 pr-4 uppercase font-bold {{ $sc->level === 'blokir' ? 'text-rose-700' : ($sc->level === 'suspend' ? 'text-amber-700' : 'text-blue-700') }}">{{ $sc->level }}</td>
                                <td class="py-2.5 pr-4 text-slate-600">{{ $sc->reason }}</td>
                                <td class="py-2.5 pr-4 text-slate-500">{{ optional($sc->expires_at)->format('d M Y H:i') ?? 'Permanen / Catatan' }}</td>
                                <td class="py-2.5 text-slate-400">{{ $sc->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>
@endsection
