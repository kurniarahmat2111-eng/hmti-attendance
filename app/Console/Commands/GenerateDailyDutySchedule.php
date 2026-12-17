<?php

namespace App\Console\Commands;

use App\Models\Department;
use App\Models\DutySchedule;
use App\Models\ManagementPeriod;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateDailyDutySchedule extends Command
{
    protected $signature = 'app:generate-daily-duty-schedule';

    protected $description = 'Membuat jadwal piket sekretariat HMTI secara otomatis berdasarkan hari';

    public function handle(): int
    {
        $today = now()->toDateString();

        // Pemetaan hari berdasarkan ISO weekday:
        // 1 = Senin, 2 = Selasa, ..., 7 = Minggu.
        $departmentSchedule = [
            1 => 1, // Senin: Keanggotaan
            2 => 5, // Selasa: Litbang
            3 => 3, // Rabu: Humas
            4 => 4, // Kamis: Medkom
            5 => 2, // Jumat: Akprof
        ];

        $day = now()->dayOfWeekIso;

        // Tidak ada piket pada Sabtu dan Minggu.
        if (!isset($departmentSchedule[$day])) {
            $this->info('Hari ini tidak terdapat jadwal piket HMTI.');
            return self::SUCCESS;
        }

        $departmentId = $departmentSchedule[$day];

        // Pastikan periode kepengurusan aktif.
        $period = ManagementPeriod::query()
            ->where('is_active', true)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->first();

        if (!$period) {
            $this->error('Tidak ditemukan periode kepengurusan aktif.');
            return self::FAILURE;
        }

        // Pastikan departemen tersedia dan aktif.
        $department = Department::query()
            ->whereKey($departmentId)
            ->where('is_active', true)
            ->first();

        if (!$department) {
            $this->error("Departemen ID {$departmentId} tidak ditemukan atau tidak aktif.");
            return self::FAILURE;
        }

        $result = DB::transaction(function () use (
            $today,
            $period,
            $department
        ) {
            // Jangan membuat jadwal kedua pada tanggal yang sama.
            $existingSchedule = DutySchedule::query()
                ->whereDate('duty_date', $today)
                ->lockForUpdate()
                ->first();

            if ($existingSchedule) {
                if (
                    (int) $existingSchedule->department_id
                        === (int) $department->id
                    &&
                    (int) $existingSchedule->management_period_id
                        === (int) $period->id
                ) {
                    return 'exists';
                }

                return 'conflict';
            }

            DutySchedule::create([
                'management_period_id' => $period->id,
                'department_id' => $department->id,
                'management_member_id' => null,
                'duty_date' => $today,
                'start_time' => '07:30:00',
                'end_time' => '17:40:00',
                'location' => 'Sekretariat HMTI',
                'notes' => 'Jadwal piket otomatis berdasarkan jadwal harian HMTI.',
                'status' => 'scheduled',
            ]);

            return 'created';
        });

        if ($result === 'exists') {
            $this->info('Jadwal piket hari ini sudah tersedia. Tidak ada duplikasi.');
            return self::SUCCESS;
        }

        if ($result === 'conflict') {
            $this->warn('Sudah terdapat jadwal lain pada tanggal ini.');
            $this->warn('Jadwal lama tidak diubah atau ditimpa.');
            return self::SUCCESS;
        }

        $this->info('Jadwal piket berhasil dibuat.');
        $this->info("Tanggal: {$today}");
        $this->info("Departemen: {$department->name}");
        $this->info('Jam: 07.30–17.40 WIB');

        return self::SUCCESS;
    }
}
