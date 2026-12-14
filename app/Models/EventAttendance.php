<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventAttendance extends Model
{
    protected $fillable = [
        'event_id',
        'member_id',
        'attended_at',
        'attendance_method',
    ];

    protected function casts(): array
    {
        return [
            'attended_at' => 'datetime',
        ];
    }

    // Absensi terhubung ke satu kegiatan
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    // Absensi terhubung ke satu anggota
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}