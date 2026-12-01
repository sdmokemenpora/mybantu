<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SopChecklistItem extends Model
{
    use HasFactory;

    protected $table = 'sop_checklist_items';

    protected $fillable = [
        'sop_session_id',
        'area_key',
        'title',
        'is_custom_request',
        'is_required',
        'is_checked',
        'checked_at',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_custom_request' => 'boolean',
            'is_required' => 'boolean',
            'is_checked' => 'boolean',
            'checked_at' => 'datetime',
        ];
    }

    public function session()
    {
        return $this->belongsTo(SopSession::class, 'sop_session_id');
    }
}
