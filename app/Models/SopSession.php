<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SopSession extends Model
{
    use HasFactory;

    protected $table = 'sop_sessions';

    protected $fillable = [
        'id_transaksi',
        'work_date',
        'user_id',
        'worker_id',
        'service_type',
        'allow_area_photo',
        'allow_valuables_photo',
        'special_requests',
        'checked_in_at',
        'checkin_lat',
        'checkin_lng',
        'checkin_distance_km',
        'checked_out_at',
        'checkout_lat',
        'checkout_lng',
        'status',
        'confirmation_deadline_at',
        'confirmed_at',
        'confirmed_by',
        'customer_notified_started',
        'customer_notified_finished',
    ];

    protected function casts(): array
    {
        return [
            'work_date' => 'date',
            'allow_area_photo' => 'boolean',
            'allow_valuables_photo' => 'boolean',
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
            'confirmation_deadline_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'customer_notified_started' => 'boolean',
            'customer_notified_finished' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function worker()
    {
        return $this->belongsTo(Worker::class, 'worker_id');
    }

    public function evidences()
    {
        return $this->hasMany(SopEvidence::class, 'sop_session_id');
    }

    public function checklistItems()
    {
        return $this->hasMany(SopChecklistItem::class, 'sop_session_id')->orderBy('sort_order')->orderBy('id');
    }

    public function reworkRequests()
    {
        return $this->hasMany(SopReworkRequest::class, 'sop_session_id')->latest();
    }

    public function audits()
    {
        return $this->hasMany(SopAudit::class, 'sop_session_id')->latest();
    }

    public function hasOpenRework(): bool
    {
        return $this->reworkRequests()->where('status', 'open')->exists();
    }

    public function isApproved(): bool
    {
        return in_array($this->status, ['approved', 'auto_approved'], true);
    }

    public function checklistCompletionPercent(): int
    {
        $items = $this->relationLoaded('checklistItems')
            ? $this->checklistItems
            : $this->checklistItems()->get();

        if ($items->isEmpty()) {
            return 100;
        }

        $checked = $items->where('is_checked', true)->count();
        return (int) round(($checked / $items->count()) * 100);
    }
}
