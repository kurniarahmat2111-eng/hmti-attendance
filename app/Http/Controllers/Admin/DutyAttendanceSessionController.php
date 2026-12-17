<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DutySchedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class DutyAttendanceSessionController extends Controller
{
    /**
     * Sesi dibuka otomatis oleh scheduler.
     * Admin tidak perlu membuka sesi secara manual.
     */
    public function start(DutySchedule $dutySchedule): JsonResponse
    {
        return response()->json([
            'message' => 'Sesi Absensi Piket dibuka otomatis pukul 07.30 WIB.',
        ], 403);
    }

    /**
     * Mempertahankan endpoint lama tanpa membuat token baru.
     * Rotasi token hanya dilakukan oleh scheduler.
     */
    public function refreshToken(DutySchedule $dutySchedule): JsonResponse
    {
        $session = $dutySchedule->attendanceSession;

        if (
            !$session ||
            !$session->is_active ||
            !$session->token_encrypted ||
            !$session->expires_at ||
            $session->expires_at->isPast()
        ) {
            return response()->json([
                'message' => 'QR tidak aktif atau sudah kedaluwarsa.',
            ], 410);
        }

        return response()->json([
            'token' => Crypt::decryptString($session->token_encrypted),
            'expires_at' => $session->expires_at->toIso8601String(),
        ]);
    }

    /**
     * Admin dapat menutup sesi secara manual.
     */
    public function close(DutySchedule $dutySchedule): JsonResponse
    {
        return DB::transaction(function () use ($dutySchedule) {
            $session = $dutySchedule->attendanceSession()
                ->lockForUpdate()
                ->first();

            if (!$session || !$session->is_active) {
                return response()->json([
                    'message' => 'Tidak ada sesi piket yang aktif.',
                ], 404);
            }

            $session->update([
                'token_hash' => null,
                'token_encrypted' => null,
                'token_rotated_at' => null,
                'expires_at' => null,
                'is_active' => false,
                'ended_at' => now(),
            ]);

            return response()->json([
                'message' => 'Sesi Absensi Piket berhasil ditutup.',
            ]);
        });
    }

    /**
     * Mengambil status sesi dan QR aktif untuk ditampilkan admin.
     */
    public function show(DutySchedule $dutySchedule): JsonResponse
    {
        $session = $dutySchedule->attendanceSession;

        $isActive = $session
            && $session->is_active
            && $session->expires_at
            && $session->expires_at->isFuture()
            && $session->token_encrypted;

        $token = null;

        if ($isActive) {
            $token = Crypt::decryptString($session->token_encrypted);
        }

        return response()->json([
            'schedule_id' => $dutySchedule->id,
            'is_active' => (bool) $isActive,
            'token' => $token,
            'started_at' => $session?->started_at?->toIso8601String(),
            'ended_at' => $session?->ended_at?->toIso8601String(),
            'token_rotated_at' => $session?->token_rotated_at?->toIso8601String(),
            'expires_at' => $session?->expires_at?->toIso8601String(),
        ]);
    }
}
