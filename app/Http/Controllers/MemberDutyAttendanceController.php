<?php

namespace App\Http\Controllers;

use App\Models\DutySchedule;
use App\Models\DutyAttendance;
use App\Models\DutyAttendanceSession;
use App\Models\ManagementMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MemberDutyAttendanceController extends Controller
{
    private const SECRETARIAT_LAT = -0.913116513347136;
    private const SECRETARIAT_LNG = 100.4640555516484;
    private const MAX_DISTANCE = 200;
    private const MAX_GPS_ACCURACY = 50;

    public function index(Request $request)
    {
        $member = $request->user()->member;

        if (!$member) {
            abort(404, 'Data anggota belum terhubung.');
        }

        $today = now()->toDateString();

        $managementMembers = $member->managementMembers()
            ->where('is_active', true)
            ->whereHas('managementPeriod', function ($query) use ($today) {
                $query->where('is_active', true)
                    ->whereDate('start_date', '<=', $today)
                    ->whereDate('end_date', '>=', $today);
            })
            ->with(['department', 'position', 'managementPeriod'])
            ->get();

        $schedules = DutySchedule::with([
            'department',
            'attendanceSession',
            'dutyAttendances',
        ])
            ->whereDate('duty_date', $today)
            ->where('status', 'scheduled')
            ->whereHas('department', function ($query) {
                $query->where('is_active', true);
            })
            ->whereIn(
                'department_id',
                $managementMembers->pluck('department_id')->filter()
            )
            ->get();

        return view('member.duty-scanner', compact(
            'member',
            'managementMembers',
            'schedules'
        ));
    }

    public function scan(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'size:64'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'accuracy' => [
                'required',
                'numeric',
                'min:0',
                'max:' . self::MAX_GPS_ACCURACY,
            ],
        ]);

        $member = $request->user()->member;

        if (!$member || $member->membership_status !== 'active') {
            throw ValidationException::withMessages([
                'member' => 'Akun anggota tidak aktif atau belum terhubung.',
            ]);
        }

        $now = now();
        $today = $now->toDateString();

        $startTime = $now->copy()->setTime(7, 30);
        $endTime = $now->copy()->setTime(17, 40);

        if ($now->lt($startTime) || $now->greaterThanOrEqualTo($endTime)) {
            throw ValidationException::withMessages([
                'token' => 'Absensi hanya tersedia pukul 07.30–17.40 WIB.',
            ]);
        }

        $distance = $this->calculateDistance(
            (float) $validated['latitude'],
            (float) $validated['longitude']
        );

        if ($distance > self::MAX_DISTANCE) {
            throw ValidationException::withMessages([
                'location' => 'Kamu berada di luar radius 200 meter sekretariat.',
            ]);
        }

        return DB::transaction(function () use (
            $validated,
            $member,
            $today,
            $distance
        ) {
            $managementMembers = ManagementMember::query()
                ->where('member_id', $member->id)
                ->where('is_active', true)
                ->whereHas('managementPeriod', function ($query) use ($today) {
                    $query->where('is_active', true)
                        ->whereDate('start_date', '<=', $today)
                        ->whereDate('end_date', '>=', $today);
                })
                ->get();

            if ($managementMembers->isEmpty()) {
                throw ValidationException::withMessages([
                    'member' => 'Kamu bukan anggota kepengurusan aktif.',
                ]);
            }

            $schedules = DutySchedule::query()
                ->whereDate('duty_date', $today)
                ->where('status', 'scheduled')
                ->whereHas('department', function ($query) {
                    $query->where('is_active', true);
                })
                ->with('attendanceSession')
                ->get();

            $submittedTokenHash = hash('sha256', $validated['token']);

            foreach ($managementMembers as $managementMember) {
                $schedule = $schedules->first(function ($schedule) use (
                    $managementMember
                ) {
                    return (int) $schedule->department_id
                            === (int) $managementMember->department_id
                        && (int) $schedule->management_period_id
                            === (int) $managementMember->management_period_id;
                });

                if (!$schedule) {
                    continue;
                }

                $session = $schedule->attendanceSession;

                if (!$session) {
                    continue;
                }

                // Kunci sesi untuk mencegah dua permintaan
                // memproses absensi yang sama secara bersamaan.
                $session = DutyAttendanceSession::query()
                    ->whereKey($session->id)
                    ->lockForUpdate()
                    ->first();

                if (
                    !$session ||
                    !$session->is_active ||
                    !$session->expires_at ||
                    !$session->expires_at->isFuture() ||
                    !$session->token_hash
                ) {
                    continue;
                }

                if (!hash_equals(
                    $session->token_hash,
                    $submittedTokenHash
                )) {
                    continue;
                }

                $alreadyAttended = DutyAttendance::query()
                    ->where('duty_schedule_id', $schedule->id)
                    ->where(
                        'management_member_id',
                        $managementMember->id
                    )
                    ->exists();

                if ($alreadyAttended) {
                    throw ValidationException::withMessages([
                        'token' => 'Kamu sudah melakukan absensi piket hari ini.',
                    ]);
                }

                DutyAttendance::create([
                    'duty_schedule_id' => $schedule->id,
                    'management_member_id' => $managementMember->id,
                    'attended_at' => now(),
                    'attendance_method' => 'qr',
                    'latitude' => $validated['latitude'],
                    'longitude' => $validated['longitude'],
                    'accuracy_meters' => $validated['accuracy'],
                    'distance_meters' => round($distance, 2),
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Absensi piket berhasil dicatat.',
                    'distance' => round($distance, 2),
                ]);
            }

            throw ValidationException::withMessages([
                'token' => 'QR tidak valid, bukan untuk departemenmu, atau sesi sudah berakhir.',
            ]);
        });
    }

    private function calculateDistance(
        float $latitude,
        float $longitude
    ): float {
        $earthRadius = 6371000;

        $lat1 = deg2rad(self::SECRETARIAT_LAT);
        $lat2 = deg2rad($latitude);

        $deltaLat = deg2rad($latitude - self::SECRETARIAT_LAT);
        $deltaLng = deg2rad($longitude - self::SECRETARIAT_LNG);

        $a = sin($deltaLat / 2) ** 2
            + cos($lat1) * cos($lat2)
            * sin($deltaLng / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
