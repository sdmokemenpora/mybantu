<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Worker;
use App\Models\Province;
use App\Models\Regency;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Services\BruteForceMonitor;

class AuthController extends Controller
{
    public function __construct(
        private readonly BruteForceMonitor $bruteForceMonitor,
    ) {
    }

    // Form Login (Hanya untuk Majikan & Mitra ART; Admin wajib lewat /admin/login)
    public function showLogin(Request $request)
    {
        $requestedRole = $request->query('role', 'user');
        $role = in_array($requestedRole, ['user', 'worker'], true) ? $requestedRole : 'user';
        return view('auth.login', compact('role'));
    }

    // Proses Login Ketat Sesuai Role (Majikan -> guard web, Mitra ART -> guard worker; Admin dilarang lewat sini)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
            'role'     => 'nullable|string|in:user,worker',
        ]);

        $role = $request->input('role', 'user') === 'worker' ? 'worker' : 'user';
        $guard = $role === 'worker' ? 'worker' : 'web';
        $email = strtolower(trim($credentials['email']));

        if ($blocked = $this->bruteForceMonitor->ensureIsNotRateLimited($request, $email, $guard)) {
            return $blocked;
        }

        if ($role === 'worker') {
            if (Auth::guard('worker')->attempt(['email' => $email, 'password' => $credentials['password']])) {
                // Pastikan tidak ada sesi lintas role yang masih aktif
                Auth::guard('web')->logout();
                Auth::guard('admin')->logout();

                $request->session()->regenerate();
                $this->bruteForceMonitor->recordSuccess($request, $email, 'worker');

                $intended = $request->session()->get('url.intended');
                if ($intended && str_contains($intended, '/worker')) {
                    return redirect()->intended(route('worker.transaksi'))
                        ->with('success', 'Selamat datang kembali, Mitra ART ' . Auth::guard('worker')->user()->fullname . '!');
                }

                return redirect()->route('worker.transaksi')
                    ->with('success', 'Selamat datang kembali, Mitra ART ' . Auth::guard('worker')->user()->fullname . '!');
            }

            $this->bruteForceMonitor->recordFailedAttempt($request, $email, 'worker');

            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai untuk akun Mitra ART.'])
                ->withInput($request->only('email', 'role'));
        }

        // Login khusus Majikan (guard web saja — tanpa fallback ke Admin atau Mitra ART)
        if (Auth::guard('web')->attempt(['email' => $email, 'password' => $credentials['password']])) {
            // Pastikan tidak ada sesi lintas role yang masih aktif
            Auth::guard('worker')->logout();
            Auth::guard('admin')->logout();

            $request->session()->regenerate();
            $this->bruteForceMonitor->recordSuccess($request, $email, 'web');

            $intended = $request->session()->get('url.intended');
            if ($intended && !str_contains($intended, '/admin') && !str_contains($intended, '/worker')) {
                return redirect()->intended(route('home'))
                    ->with('success', 'Selamat datang kembali, ' . Auth::guard('web')->user()->name . '!');
            }

            return redirect()->route('home')
                ->with('success', 'Selamat datang kembali, ' . Auth::guard('web')->user()->name . '!');
        }

        $this->bruteForceMonitor->recordFailedAttempt($request, $email, 'web');

        return back()
            ->withErrors(['email' => 'Email atau kata sandi tidak sesuai untuk akun Majikan.'])
            ->withInput($request->only('email', 'role'));
    }

    // Form Register Pelanggan (Majikan)
    public function showRegister()
    {
        $provinces = Province::with('regencies')->orderBy('name')->get();
        return view('auth.register', compact('provinces'));
    }

    // Proses Register Pelanggan
    public function register(Request $request)
    {
        $validated = $request->validate([
            'fullname'       => 'required|string|max:255',
            'email'          => 'required|string|email|max:255|unique:users',
            'password'       => 'required|string|min:6',
            'nik'            => 'required|string|max:16',
            'phone_number'   => 'required|string',
            'provinsi'       => 'required|string|max:120',
            'kabupaten'      => 'required|string|max:120',
            'alamat_lengkap' => 'required|string',
        ], [
            'provinsi.required'  => 'Provinsi domisili wajib dipilih.',
            'kabupaten.required' => 'Kota / Kabupaten domisili wajib dipilih.',
        ]);

        $birthDate = null;
        if ($request->birth_year && $request->birth_month && $request->birth_day) {
            $birthDate = "{$request->birth_year}-{$request->birth_month}-{$request->birth_day}";
        }

        $sex = is_array($request->sex) ? implode(', ', $request->sex) : $request->sex;

        $user = User::create([
            'name'           => $validated['fullname'],
            'email'          => $validated['email'],
            'password'       => Hash::make($validated['password']),
            'nik'            => $validated['nik'],
            'phone_number'   => $validated['phone_number'],
            'sex'            => $sex,
            'birth_date'     => $birthDate,
            'provinsi'       => $validated['provinsi'],
            'kabupaten'      => $validated['kabupaten'],
            'alamat_lengkap' => $validated['alamat_lengkap'],
        ]);

        Auth::guard('web')->login($user);

        return redirect()->route('home')->with('success', 'Pendaftaran akun majikan berhasil! Selamat datang di MyBantu.');
    }

    // Proses Logout Majikan
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Anda telah berhasil logout.');
    }

    // Proses Logout Mitra ART (Worker)
    public function logoutWorker(Request $request)
    {
        Auth::guard('worker')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Anda telah berhasil logout sebagai Mitra ART.');
    }
}
