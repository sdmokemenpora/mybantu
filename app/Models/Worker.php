<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Worker extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'workers';

    public const EMERGENCY_CONTACT_RELATIONS = [
        'Pasangan (Suami/Istri)',
        'Orang Tua',
        'Saudara Kandung',
        'Kerabat / Keluarga Lainnya',
    ];

    protected $fillable = [
        'fullname',
        'email',
        'password',
        'nik',
        'phone_number',
        'emergency_contact_name',
        'emergency_contact_relation',
        'emergency_contact_phone',
        'emergency_contact_verified_at',
        'emergency_contact_verified_by',
        'sex',
        'birth_date',
        'provinsi',
        'kabupaten',
        'kecamatan',
        'alamat_lengkap',
        'foto_path',
        'ktp_path',
        'skck_path',
        'tipe_pekerjaan',
        'description',
        'status_data',  
        'status_worker',
        'sop_level',
        'sop_compliance_score',
        'sop_onboarding_passed',
        'code_of_ethics_signed_at',
        'suspended_until',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'sop_onboarding_passed' => 'boolean',
            'code_of_ethics_signed_at' => 'datetime',
            'suspended_until' => 'datetime',
            'emergency_contact_verified_at' => 'datetime',
        ];
    }

    /**
     * Menormalisasi nomor HP Indonesia ke format digit kanonik (62...) untuk perbandingan & tautan WhatsApp.
     */
    public static function normalizePhoneNumber(?string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $phone);
        if ($digits === '') {
            return '';
        }
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }

    /**
     * Memastikan nomor kontak darurat berbeda dari nomor utama mitra setelah dinormalisasi.
     */
    public static function isEmergencyPhoneDifferent(?string $primaryPhone, ?string $emergencyPhone): bool
    {
        $primary = self::normalizePhoneNumber($primaryPhone);
        $emergency = self::normalizePhoneNumber($emergencyPhone);

        if ($primary === '' || $emergency === '') {
            return true;
        }

        return $primary !== $emergency;
    }

    /**
     * Closure validasi nomor kontak darurat agar konsisten di form daftar, profil mitra, dan edit admin.
     */
    public static function emergencyPhoneRule(?string $primaryPhone): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail) use ($primaryPhone): void {
            $digits = preg_replace('/[^0-9]/', '', (string) $value);
            if (strlen($digits) < 9 || strlen($digits) > 15) {
                $fail('Nomor HP / WhatsApp darurat harus terdiri dari 9 hingga 15 digit angka yang valid.');
                return;
            }
            if (!self::isEmergencyPhoneDifferent($primaryPhone, (string) $value)) {
                $fail('Nomor kontak darurat tidak boleh sama dengan nomor WhatsApp utama mitra.');
            }
        };
    }

    public function hasEmergencyContact(): bool
    {
        return trim((string) $this->emergency_contact_name) !== ''
            && trim((string) $this->emergency_contact_phone) !== '';
    }

    public function hasVerifiedEmergencyContact(): bool
    {
        return $this->hasEmergencyContact() && $this->emergency_contact_verified_at !== null;
    }

    public function emergencyWhatsappUrl(?string $message = null): ?string
    {
        $wa = self::normalizePhoneNumber($this->emergency_contact_phone);
        if ($wa === '') {
            return null;
        }

        $url = "https://wa.me/{$wa}";
        if ($message !== null && $message !== '') {
            $url .= '?text=' . urlencode($message);
        }

        return $url;
    }

    public function emergencyVerifiedByAdmin()
    {
        return $this->belongsTo(Admin::class, 'emergency_contact_verified_by');
    }

    public function isSuspended(): bool
    {
        return $this->suspended_until !== null && $this->suspended_until->isFuture();
    }

    public function sopSessions()
    {
        return $this->hasMany(SopSession::class, 'worker_id');
    }

    public function sopOnboardings()
    {
        return $this->hasMany(WorkerSopOnboarding::class, 'worker_id')->latest();
    }

    public function sanctions()
    {
        return $this->hasMany(WorkerSanction::class, 'worker_id')->latest();
    }

    /**
     * Cek apakah status data worker sudah terverifikasi
     */
    public function isVerified(): bool
    {
        return in_array(strtolower($this->status_data ?? ''), ['sudah terverifikasi', 'terverifikasi']);
    }

    /**
     * Relasi ke tabel price_worker (1 Worker bisa memiliki banyak baris harga tipe pekerjaan)
     */
    public function prices()
    {
        return $this->hasMany(PriceWorker::class, 'worker_id');
    }

    /**
     * Relasi ke tabel ratings (1 Worker bisa memiliki banyak ulasan & penilaian majikan)
     */
    public function ratings()
    {
        return $this->hasMany(Rating::class, 'worker_id');
    }
}
