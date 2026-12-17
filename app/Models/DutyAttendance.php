<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DutyAttendance extends Model
{
    protected $fillable = [
        'duty_schedule_id',
        'management_member_id',
        'attended_at',
        'attendance_method',
        'notes',
        'latitude',
        'longitude',
        'accuracy_meters',
        'distance_meters',
    ];

    protected function casts(): array
    {
        return [
            'attended_at' => 'datetime',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'accuracy_meters' => 'decimal:2',
            'distance_meters' => 'decimal:2',
        ];
    }

    public function dutySchedule(): BelongsTo
    {
        return $this->belongsTo(DutySchedule::class);
    }

    public function managementMember(): BelongsTo
    {
        return $this->belongsTo(ManagementMember::class);
    }
}
