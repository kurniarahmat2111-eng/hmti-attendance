<?php

namespace App\Console\Commands;

use App\Models\DutySchedule;
use App\Models\DutyAttendanceSession;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class ManageDutyAttendanceSessions extends Command
{
    protected $signature = 'app:manage-duty-attendance-sessions';

    protected $description = 'Mengelola sesi QR Absensi Piket harian secara otomatis';

    public function handle(): int
    {
        $now = now();
        $today = $now->toDateString();

        $startTime = Carbon::today()->setTime(7, 30);
        $endTime = Carbon::today()->setTime(17, 40);

        $schedules = DutySchedule::with('attendanceSession')
            ->whereDate('duty_date', $today)
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->get();

        // Sebelum jam operasional.
        if ($now->lt($startTime)) {
            $this->info('Sesi Absensi Piket belum memasuki waktu operasional.');
            return self::SUCCESS;
        }

        // Tutup sesi otomatis pukul 17.40 WIB.
        if ($now->greaterThanOrEqualTo($endTime)) {
            foreach ($schedules as $schedule) {
                $session = $schedule->attendanceSession;

                if ($session && $session->is_active) {
                    $session->update([
                        'token_hash' => null,
                        'token_encrypted' => null,
                        'token_rotated_at' => null,
                        'expires_at' => null,
                        'is_active' => false,
                        'ended_at' => $now,
                    ]);
                }
            }

            $this->info('Seluruh sesi Absensi Piket hari ini telah ditutup.');
            return self::SUCCESS;
        }

        foreach ($schedules as $schedule) {
            $session = $schedule->attendanceSession;

            if (!$session) {
                $session = new DutyAttendanceSession();
                $session->duty_schedule_id = $schedule->id;
            }

            // Jangan membuka kembali sesi yang sudah ditutup manual.
            if (
                $session->exists &&
                !$session->is_active &&
                $session->ended_at !== null
            ) {
                continue;
            }

            // QR hanya perlu dibuat sekali untuk satu hari.
            $mustCreate = !$session->is_active
                || !$session->token_hash
                || !$session->token_encrypted
                || !$session->expires_at
                || !$session->expires_at->equalTo($endTime);

            if (!$mustCreate) {
                continue;
            }

            $token = Str::random(64);

            $session->fill([
                'token_hash' => hash('sha256', $token),
                'token_encrypted' => Crypt::encryptString($token),
                'token_rotated_at' => $startTime,
                'expires_at' => $endTime,
                'is_active' => true,
                'started_at' => $session->started_at ?? $now,
                'ended_at' => null,
            ]);

            $session->save();

            $this->info(
                "QR jadwal #{$schedule->id} dibuat. Berlaku sampai 17:40 WIB."
            );
        }

        $this->info('Pemeriksaan sesi Absensi Piket selesai.');

        return self::SUCCESS;
    }
}
