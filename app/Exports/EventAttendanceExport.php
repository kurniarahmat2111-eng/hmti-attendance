<?php

namespace App\Exports;

use App\Models\EventAttendance;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EventAttendanceExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    protected int $eventId;

    public function __construct(int $eventId)
    {
        $this->eventId = $eventId;
    }

    public function query()
    {
        return EventAttendance::query()
            ->with('member')
            ->where('event_id', $this->eventId)
            ->orderBy('attended_at');
    }

    public function headings(): array
    {
        return [
            'No.',
            'NIM',
            'Nomor Registrasi',
            'Nama Anggota',
            'Email',
            'Nomor HP',
            'Angkatan',
            'Waktu Kehadiran',
            'Metode Absensi',
        ];
    }

    public function map($attendance): array
    {
        static $number = 0;
        $number++;

        return [
            $number,
            $attendance->member->nim,
            $attendance->member->registration_number,
            $attendance->member->name,
            $attendance->member->email,
            $attendance->member->phone,
            $attendance->member->cohort_year,
            $attendance->attended_at->format('d-m-Y H:i:s'),
            strtoupper($attendance->attendance_method),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => '142B4A'],
                ],
            ],
        ];
    }
}