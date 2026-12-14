<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class MemberDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $member = $user->member;

        if (!$member) {
            abort(404, 'Data anggota belum terhubung dengan akun ini.');
        }

        $attendances = $member->eventAttendances()
            ->with('event')
            ->latest('attended_at')
            ->paginate(10);

        $totalAttendance = $member->eventAttendances()->count();

        $upcomingEvents = Event::where('status', '!=', 'draft')
            ->where('start_at', '>=', now())
            ->orderBy('start_at')
            ->take(5)
            ->get();

        return view('member.dashboard', compact(
            'member',
            'attendances',
            'totalAttendance',
            'upcomingEvents'
        ));
    }
}