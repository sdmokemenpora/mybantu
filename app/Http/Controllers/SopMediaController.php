<?php

namespace App\Http\Controllers;

use App\Models\SopEvidence;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SopMediaController extends Controller
{
    /**
     * Sajikan file foto/video bukti kerja SOP secara privat (hanya Majikan pemilik, ART pemilik, atau Admin).
     */
    public function show(SopEvidence $evidence)
    {
        $session = $evidence->session;
        if (!$session) {
            abort(404);
        }

        $isAdmin = Auth::guard('admin')->check();
        $isOwnerCustomer = Auth::guard('web')->check() && (int) Auth::guard('web')->id() === (int) $session->user_id;
        $isOwnerWorker = Auth::guard('worker')->check() && (int) Auth::guard('worker')->id() === (int) $session->worker_id;

        if (!$isAdmin && !$isOwnerCustomer && !$isOwnerWorker) {
            if (!Auth::guard('web')->check() && !Auth::guard('worker')->check()) {
                return redirect()->route('login');
            }
            abort(403, 'Anda tidak memiliki izin mengakses dokumentasi privasi rumah ini.');
        }

        if ($evidence->isPurged()) {
            abort(410, 'Media bukti kerja telah dihapus otomatis sesuai kebijakan privasi retensi 30 hari.');
        }

        if (!$evidence->file_path || !Storage::disk('local')->exists($evidence->file_path)) {
            abort(404, 'Berkas bukti kerja tidak ditemukan.');
        }

        return Storage::disk('local')->response($evidence->file_path, null, [
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }
}
