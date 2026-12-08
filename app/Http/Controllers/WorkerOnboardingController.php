<?php

namespace App\Http\Controllers;

use App\Models\WorkerSopOnboarding;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkerOnboardingController extends Controller
{
    public static function quizQuestions(): array
    {
        return [
            'q1' => [
                'question' => 'Bagaimana aturan pengambilan foto bukti kerja Before & After di MyBantu?',
                'options' => [
                    'a' => 'Mengunggah foto lama dari galeri HP agar cepat selesai',
                    'b' => 'Mengambil langsung lewat kamera aplikasi dengan cap waktu & lokasi sesuai daftar area',
                    'c' => 'Memotret seluruh sudut rumah termasuk dokumen pribadi Majikan',
                ],
                'correct' => 'b',
            ],
            'q2' => [
                'question' => 'Apa yang harus dilakukan jika Majikan menulis permintaan khusus seperti "jangan sentuh ruang kerja"?',
                'options' => [
                    'a' => 'Tetap dibersihkan supaya rapi',
                    'b' => 'Mematuhi permintaan khusus tersebut dan mencentangnya pada checklist SOP',
                    'c' => 'Mengabaikan catatan bila waktu terbatas',
                ],
                'correct' => 'b',
            ],
            'q3' => [
                'question' => 'Bagaimana sikap yang benar terkait privasi rumah Majikan?',
                'options' => [
                    'a' => 'Dilarang memotret area pribadi di luar tugas dan dilarang membagikan foto rumah ke pihak mana pun',
                    'b' => 'Boleh mengunggah foto hasil bersih-bersih ke status WhatsApp pribadi untuk promosi',
                    'c' => 'Boleh membawa teman atau keluarga untuk membantu bekerja tanpa izin',
                ],
                'correct' => 'a',
            ],
            'q4' => [
                'question' => 'Apa aturan keselamatan kerja saat menggunakan cairan pembersih kimia dan tangga?',
                'options' => [
                    'a' => 'Mencampur cairan pemutih dan pembersih lantai agar lebih wangi',
                    'b' => 'Membaca label, memakai sarung tangan/ventilasi cukup, dan memastikan tangga stabil sebelum naik',
                    'c' => 'Menggunakan kursi putar sebagai pengganti tangga',
                ],
                'correct' => 'b',
            ],
            'q5' => [
                'question' => 'Kapan dana Rekening Bersama (Rekber) dapat dicairkan oleh Mitra ART?',
                'options' => [
                    'a' => 'Langsung saat ART baru tiba di rumah Majikan',
                    'b' => 'Setelah Check-in, checklist & foto Before/After lengkap, dan Majikan mengonfirmasi selesai (atau otomatis dalam 24 jam tanpa komplain)',
                    'c' => 'Tanpa perlu mengunggah foto atau checklist pekerjaan',
                ],
                'correct' => 'b',
            ],
        ];
    }

    public function show()
    {
        $worker = Auth::guard('worker')->user();
        $questions = self::quizQuestions();
        $latestOnboarding = WorkerSopOnboarding::where('worker_id', $worker->id)->latest()->first();

        return view('worker.onboarding', compact('worker', 'questions', 'latestOnboarding'));
    }

    public function submit(Request $request)
    {
        $worker = Auth::guard('worker')->user();
        $questions = self::quizQuestions();

        $rules = [
            'agreed_appearance_ethics' => 'accepted',
            'agreed_privacy_rules' => 'accepted',
            'agreed_safety_rules' => 'accepted',
            'signed_fullname' => 'required|string|min:3|max:150',
        ];
        foreach (array_keys($questions) as $qKey) {
            $rules["answers.{$qKey}"] = 'required|in:a,b,c';
        }

        $validated = $request->validate($rules, [
            'agreed_appearance_ethics.accepted' => 'Anda wajib menyetujui Standar Penampilan & Etika Kerja.',
            'agreed_privacy_rules.accepted' => 'Anda wajib menyetujui Aturan Privasi Rumah Pemesan.',
            'agreed_safety_rules.accepted' => 'Anda wajib menyetujui Aturan Keselamatan Kerja.',
            'signed_fullname.required' => 'Ketik nama lengkap Anda sebagai tanda tangan digital Kode Etik.',
        ]);

        $answers = $validated['answers'];
        $correctCount = 0;
        foreach ($questions as $qKey => $qCfg) {
            if (($answers[$qKey] ?? null) === $qCfg['correct']) {
                $correctCount++;
            }
        }

        $score = (int) round(($correctCount / count($questions)) * 100);
        $passed = $score >= 80;
        $now = Carbon::now();

        WorkerSopOnboarding::create([
            'worker_id' => $worker->id,
            'quiz_score' => $score,
            'passed' => $passed,
            'quiz_answers' => $answers,
            'agreed_appearance_ethics' => true,
            'agreed_privacy_rules' => true,
            'agreed_safety_rules' => true,
            'signed_fullname' => trim($validated['signed_fullname']),
            'signature_ip' => $request->ip(),
            'signed_at' => $now,
        ]);

        if ($passed) {
            $worker->update([
                'sop_onboarding_passed' => true,
                'code_of_ethics_signed_at' => $now,
            ]);

            return redirect()->route('worker.transaksi')
                ->with('success', "Selamat! Anda lulus Onboarding SOP & Kode Etik (Skor {$score}/100). Anda sekarang siap menerima pesanan Majikan.");
        }

        return back()
            ->withInput()
            ->with('error', "Skor kuis Anda {$score}/100 (minimal 80/100 untuk lulus). Silakan tinjau ringkasan SOP di atas dan coba lagi.");
    }
}
