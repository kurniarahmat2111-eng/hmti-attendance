<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DutySchedule;
use App\Models\ManagementMember;
use App\Models\ManagementPeriod;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DutyScheduleController extends Controller
{
    public function index(): View
    {
        $dutySchedules = DutySchedule::with([
            'managementPeriod',
            'managementMember.member',
            'managementMember.position',
            'dutyAttendance',
        ])
            ->orderByDesc('duty_date')
            ->paginate(10);

        return view('admin.duty-schedules.index', compact('dutySchedules'));
    }

    public function create(): View
    {
        $periods = ManagementPeriod::orderByDesc('start_date')->get();

        $managementMembers = ManagementMember::with([
            'member',
            'position',
            'managementPeriod',
        ])
            ->where('is_active', true)
            ->whereHas('managementPeriod', function ($query) {
                $query->where('is_active', true);
            })
            ->whereHas('member', function ($query) {
                $query->where('membership_status', 'active');
            })
            ->orderBy('management_period_id')
            ->get();

        return view('admin.duty-schedules.create', compact(
            'periods',
            'managementMembers'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'management_period_id' => ['required', 'exists:management_periods,id'],
            'management_member_id' => ['required', 'exists:management_members,id'],
            'duty_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'status' => ['required', 'in:scheduled,completed,cancelled'],
        ]);

        $managementMember = ManagementMember::findOrFail(
            $validated['management_member_id']
        );

        if (
            $managementMember->management_period_id !=
            $validated['management_period_id']
        ) {
            return back()->withInput()->withErrors([
                'management_member_id' =>
                    'Anggota pengurus tidak sesuai dengan periode yang dipilih.',
            ]);
        }

        if (!$managementMember->is_active) {
            return back()->withInput()->withErrors([
                'management_member_id' =>
                    'Anggota pengurus tidak aktif dan tidak dapat dijadwalkan.',
            ]);
        }

        DutySchedule::create($validated);

        return redirect()
            ->route('admin.duty-schedules.index')
            ->with('success', 'Jadwal piket berhasil ditambahkan.');
    }

    public function edit(DutySchedule $dutySchedule): View
    {
        $periods = ManagementPeriod::orderByDesc('start_date')->get();

        $managementMembers = ManagementMember::with([
            'member',
            'position',
            'managementPeriod',
        ])
            ->where(function ($query) use ($dutySchedule) {
                $query->where('is_active', true)
                    ->orWhere('id', $dutySchedule->management_member_id);
            })
            ->orderBy('management_period_id')
            ->get();

        return view('admin.duty-schedules.edit', compact(
            'dutySchedule',
            'periods',
            'managementMembers'
        ));
    }

    public function update(
        Request $request,
        DutySchedule $dutySchedule
    ): RedirectResponse {
        $validated = $request->validate([
            'management_period_id' => ['required', 'exists:management_periods,id'],
            'management_member_id' => ['required', 'exists:management_members,id'],
            'duty_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'status' => ['required', 'in:scheduled,completed,cancelled'],
        ]);

        $managementMember = ManagementMember::findOrFail(
            $validated['management_member_id']
        );

        if (
            $managementMember->management_period_id !=
            $validated['management_period_id']
        ) {
            return back()->withInput()->withErrors([
                'management_member_id' =>
                    'Anggota pengurus tidak sesuai dengan periode yang dipilih.',
            ]);
        }

        if (
            !$managementMember->is_active &&
            $managementMember->id != $dutySchedule->management_member_id
        ) {
            return back()->withInput()->withErrors([
                'management_member_id' =>
                    'Anggota pengurus tidak aktif dan tidak dapat dijadwalkan.',
            ]);
        }

        $dutySchedule->update($validated);

        return redirect()
            ->route('admin.duty-schedules.index')
            ->with('success', 'Jadwal piket berhasil diperbarui.');
    }

    public function destroy(DutySchedule $dutySchedule): RedirectResponse
    {
        if ($dutySchedule->dutyAttendance()->exists()) {
            return back()->with(
                'error',
                'Jadwal tidak dapat dihapus karena sudah memiliki catatan absensi.'
            );
        }

        $dutySchedule->delete();

        return redirect()
            ->route('admin.duty-schedules.index')
            ->with('success', 'Jadwal piket berhasil dihapus.');
    }
}