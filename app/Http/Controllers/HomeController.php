<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Worker;
use App\Models\ContactMessage;
use App\Services\LocationDistanceService;
use App\Services\WorkerAvailabilityService;

class HomeController extends Controller
{
    public function index(Request $request, LocationDistanceService $distanceService, WorkerAvailabilityService $availabilityService)
    {
        // Hanya mengambil worker aktif yang sudah diset harga di tabel price_worker (harga > 0)
        $workers = Worker::with([
                'prices' => function ($q) {
                    $q->where('harga', '>', 0);
                },
                'ratings.user'
            ])
            ->where('status_worker', 'AKTIF')
            ->whereHas('prices', function ($q) {
                $q->where('harga', '>', 0);
            })
            ->latest()
            ->take(4)
            ->get();

        $requesterLocation = $distanceService->resolveRequesterLocation($request);
        $workers = $distanceService->attachToWorkers($workers, $requesterLocation, false);
        $selectableLocations = $distanceService->selectableLocations();
        $bookingSearch = $availabilityService->resolveBookingSearch($request);

        // Daftar area & sub-wilayah Jabodetabek untuk pencarian cepat di Beranda
        $jabodetabekAreas = WorkerController::jabodetabekAreas();

        // Tetap sediakan daftar provinsi untuk kompatibilitas bila dibutuhkan
        $provinsis = Worker::where('status_worker', 'AKTIF')
            ->whereHas('prices', function ($q) {
                $q->where('harga', '>', 0);
            })
            ->select('provinsi')
            ->distinct()
            ->whereNotNull('provinsi')
            ->orderBy('provinsi')
            ->pluck('provinsi');

        return view('home', compact('workers', 'provinsis', 'jabodetabekAreas', 'requesterLocation', 'selectableLocations', 'bookingSearch'));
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
