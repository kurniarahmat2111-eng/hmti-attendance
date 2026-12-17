<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DutyAttendanceSession extends Model
{
    protected $fillable = [
        'duty_schedule_id',
        'token_hash',
        'token_encrypted',
        'token_rotated_at',
        'expires_at',
        'is_active',
        'started_at',
        'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'token_rotated_at' => 'datetime',
            'is_active' => 'boolean',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function dutySchedule(): BelongsTo
    {
        return $this->belongsTo(DutySchedule::class);
    }
}
