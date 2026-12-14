<?php

namespace App\Http\Controllers;

use App\Exports\EventAttendanceExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Event;
use App\Models\EventAttendance;
use App\Models\Member;
use Illuminate\Http\Request;

class EventAttendanceController extends Controller
{
    public function index(Event $event)
    {
        $attendances = $event->attendances()
            ->with('member')
            ->latest('attended_at')
            ->paginate(15);

        return view('event-attendances.index', compact('event', 'attendances'));
    }

    public function scanner(Event $event)
    {
        return view('event-attendances.scanner', compact('event'));
    }

    public function scan(Request $request, Event $event)
    {
        $request->validate([
            'qr_token' => ['required', 'string'],
        ]);

        if ($event->status !== 'open') {
            return response()->json([
                'success' => false,
                'message' => 'Kegiatan tidak sedang dibuka untuk absensi.',
            ], 422);
        }

        $member = Member::where('qr_token', $request->qr_token)
            ->where('membership_status', 'active')
            ->first();

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'QR tidak valid atau anggota tidak aktif.',
            ], 404);
        }

        $attendance = EventAttendance::firstOrCreate(
            [
                'event_id' => $event->id,
                'member_id' => $member->id,
            ],
            [
                'attended_at' => now(),
                'attendance_method' => 'qr',
            ]
        );

        if (!$attendance->wasRecentlyCreated) {
            return response()->json([
                'success' => false,
                'message' => 'Anggota sudah melakukan absensi pada kegiatan ini.',
            ], 409);
        }

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil dicatat.',
            'member' => [
                'name' => $member->name,
                'nim' => $member->nim,
            ],
            'attended_at' => $attendance->attended_at->format('d-m-Y H:i:s'),
        ]);
    }
        public function export(Event $event)
    {
        $fileName = 'Rekap_Absensi_' .
            str_replace(' ', '_', $event->name) . '.xlsx';

        return Excel::download(
            new EventAttendanceExport($event->id),
            $fileName
        );
    }
}