<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SopReworkRequest extends Model
{
    use HasFactory;

    protected $table = 'sop_rework_requests';

    protected $fillable = [
        'sop_session_id',
        'sop_checklist_item_id',
        'requested_by_user_id',
        'complaint_note',
        'status',
        'resolution_evidence_id',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    public function session()
    {
        return $this->belongsTo(SopSession::class, 'sop_session_id');
    }

    public function checklistItem()
    {
        return $this->belongsTo(SopChecklistItem::class, 'sop_checklist_item_id');
    }

    public function resolutionEvidence()
    {
        return $this->belongsTo(SopEvidence::class, 'resolution_evidence_id');
    }
}
