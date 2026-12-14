<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Event;
use App\Models\EventAttendance;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalAnggotaAktif = Member::where(
            'membership_status',
            'active'
        )->count();

        $totalKegiatan = Event::count();

        $absensiHariIni = EventAttendance::whereDate(
            'attended_at',
            now()->toDateString()
        )->count();

        return view('welcome', compact(
            'totalAnggotaAktif',
            'totalKegiatan',
            'absensiHariIni'
        ));
    }
}