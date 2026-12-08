<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SopAudit extends Model
{
    use HasFactory;

    protected $table = 'sop_audits';

    protected $fillable = [
        'sop_session_id',
        'admin_id',
        'result',
        'photo_quality_score',
        'checklist_accuracy_score',
        'notes',
    ];

    public function session()
    {
        return $this->belongsTo(SopSession::class, 'sop_session_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}
