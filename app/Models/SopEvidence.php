<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SopEvidence extends Model
{
    use HasFactory;

    protected $table = 'sop_evidences';

    protected $fillable = [
        'sop_session_id',
        'phase',
        'area_key',
        'area_label',
        'media_type',
        'file_path',
        'duration_seconds',
        'capture_source',
        'captured_at',
        'latitude',
        'longitude',
        'sha256_hash',
        'note',
        'expires_at',
        'purged_at',
    ];

    protected function casts(): array
    {
        return [
            'captured_at' => 'datetime',
            'expires_at' => 'datetime',
            'purged_at' => 'datetime',
        ];
    }

    public function session()
    {
        return $this->belongsTo(SopSession::class, 'sop_session_id');
    }

    public function isPurged(): bool
    {
        return $this->purged_at !== null;
    }
}
