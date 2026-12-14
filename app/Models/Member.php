<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Member extends Model
{
    protected $fillable = [
        'user_id',
        'nim',
        'registration_number',
        'name',
        'email',
        'phone',
        'cohort_year',
        'membership_status',
        'qr_token',
    ];

    /**
     * Relasi data anggota dengan akun pengguna.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi anggota dengan catatan absensi kegiatan.
     */
    public function eventAttendances(): HasMany
    {
        return $this->hasMany(EventAttendance::class);
    }

    /**
     * Relasi anggota dengan data kepengurusan.
     */
    public function managementMembers(): HasMany
    {
        return $this->hasMany(ManagementMember::class);
    }
}