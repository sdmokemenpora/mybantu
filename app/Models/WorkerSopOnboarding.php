<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkerSopOnboarding extends Model
{
    use HasFactory;

    protected $table = 'worker_sop_onboardings';

    protected $fillable = [
        'worker_id',
        'quiz_score',
        'passed',
        'quiz_answers',
        'agreed_appearance_ethics',
        'agreed_privacy_rules',
        'agreed_safety_rules',
        'signed_fullname',
        'signature_ip',
        'signed_at',
    ];

    protected function casts(): array
    {
        return [
            'passed' => 'boolean',
            'quiz_answers' => 'array',
            'agreed_appearance_ethics' => 'boolean',
            'agreed_privacy_rules' => 'boolean',
            'agreed_safety_rules' => 'boolean',
            'signed_at' => 'datetime',
        ];
    }

    public function worker()
    {
        return $this->belongsTo(Worker::class, 'worker_id');
    }
}
