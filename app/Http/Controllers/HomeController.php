<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Worker;
use App\Models\Rating;
use App\Models\ContactMessage;

class HomeController extends Controller
{
    public function index()
    {
        $activeWorkerBase = Worker::where('status_worker', 'AKTIF')
            ->whereHas('prices', function ($q) {
                $q->where('harga', '>', 0);
            });

        // Prioritaskan worker yang sudah terverifikasi tampil di urutan terdepan
        $workers = (clone $activeWorkerBase)
            ->with([
                'prices' => function ($q) {
                    $q->where('harga', '>', 0);
                },
                'ratings.user'
            ])
            ->orderByRaw("CASE WHEN status_data = 'sudah terverifikasi' THEN 0 ELSE 1 END")
            ->latest()
            ->take(4)
            ->get();

        // Mengambil daftar provinsi yang pekerjanya aktif dan sudah memiliki harga
        $provinsis = (clone $activeWorkerBase)
            ->select('provinsi')
            ->distinct()
            ->whereNotNull('provinsi')
            ->orderBy('provinsi')
            ->pluck('provinsi');

        $reviewCount = Rating::count();
        $stats = [
            'active_workers'   => (clone $activeWorkerBase)->count(),
            'verified_workers' => (clone $activeWorkerBase)->where('status_data', 'sudah terverifikasi')->count(),
            'provinces_count'  => $provinsis->count(),
            'review_count'     => $reviewCount,
            'avg_rating'       => $reviewCount > 0 ? round((float) Rating::avg('rating'), 1) : null,
        ];

        return view('home', compact('workers', 'provinsis', 'stats'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function storeContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:5'
        ]);

        ContactMessage::create($request->only('name', 'email', 'message'));
        return redirect()->back()->with('success', 'Terima kasih! Pesan Anda berhasil dikirim ke tim MyBantu.');
    }
}
