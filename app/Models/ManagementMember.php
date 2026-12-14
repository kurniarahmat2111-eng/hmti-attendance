<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManagementMember extends Model
{
    protected $fillable = [
        'management_period_id',
        'member_id',
        'position_id',
        'department_id',
        'appointment_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function managementPeriod(): BelongsTo
    {
        return $this->belongsTo(ManagementPeriod::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function dutySchedules(): HasMany
    {
        return $this->hasMany(DutySchedule::class);
    }
}