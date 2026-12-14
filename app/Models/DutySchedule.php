<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DutySchedule extends Model
{
    protected $fillable = [
        'management_period_id',
        'management_member_id',
        'duty_date',
        'start_time',
        'end_time',
        'location',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'duty_date' => 'date',
        ];
    }

    public function managementPeriod(): BelongsTo
    {
        return $this->belongsTo(ManagementPeriod::class);
    }

    public function managementMember(): BelongsTo
    {
        return $this->belongsTo(ManagementMember::class);
    }

    public function dutyAttendance(): HasOne
    {
        return $this->hasOne(DutyAttendance::class);
    }
}