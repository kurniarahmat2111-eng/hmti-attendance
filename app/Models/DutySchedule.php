<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DutySchedule extends Model
{
    protected $fillable = [
        'management_period_id',
        'department_id',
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

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function managementMember(): BelongsTo
    {
        return $this->belongsTo(ManagementMember::class);
    }

    // Relasi untuk seluruh catatan kehadiran anggota dalam satu jadwal.
    public function dutyAttendances(): HasMany
    {
        return $this->hasMany(DutyAttendance::class);
    }

    // Dipertahankan agar kompatibel dengan kode lama.
    public function dutyAttendance(): HasOne
    {
        return $this->hasOne(DutyAttendance::class);
    }
    public function attendanceSession(): HasOne
{
    return $this->hasOne(DutyAttendanceSession::class);
}
}
