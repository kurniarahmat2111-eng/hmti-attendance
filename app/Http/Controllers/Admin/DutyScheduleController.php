<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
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
        'department.managementMembers.member',
        'managementMember.member',
        'managementMember.position',
        'dutyAttendances',
        'dutyAttendance',
    ])
        ->orderByDesc('duty_date')
        ->paginate(10);

    return view('admin.duty-schedules.index', compact('dutySchedules'));
}


    public function create(): View
    {
        $periods = ManagementPeriod::orderByDesc('start_date')->get();

        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.duty-schedules.create', compact(
            'periods',
            'departments'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'management_period_id' => ['required', 'exists:management_periods,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'duty_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'status' => ['required', 'in:scheduled,completed,cancelled'],
        ]);

        $period = ManagementPeriod::findOrFail(
            $validated['management_period_id']
        );

        $department = Department::where('is_active', true)
            ->findOrFail($validated['department_id']);

        $hasMembers = ManagementMember::where(
            'management_period_id',
            $period->id
        )
            ->where('department_id', $department->id)
            ->where('is_active', true)
            ->whereHas('member', function ($query) {
                $query->where('membership_status', 'active');
            })
            ->exists();

        if (!$hasMembers) {
            return back()->withInput()->withErrors([
                'department_id' =>
                    'Departemen ini belum memiliki anggota aktif pada periode tersebut.',
            ]);
        }

        DutySchedule::create([
            ...$validated,
            'management_member_id' => null,
        ]);

        return redirect()
            ->route('admin.duty-schedules.index')
            ->with('success', 'Jadwal piket departemen berhasil ditambahkan.');
    }

    public function edit(DutySchedule $dutySchedule): View
    {
        $periods = ManagementPeriod::orderByDesc('start_date')->get();

        $departments = Department::orderBy('name')->get();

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
            'departments',
            'managementMembers'
        ));
    }


public function update(
    Request $request,
    DutySchedule $dutySchedule
): RedirectResponse {
    $isDepartmentSchedule = !is_null($dutySchedule->department_id);

    $validated = $request->validate([
        'management_period_id' => ['required', 'exists:management_periods,id'],
        'department_id' => $isDepartmentSchedule
            ? ['required', 'exists:departments,id']
            : ['nullable', 'exists:departments,id'],
        'duty_date' => ['required', 'date'],
        'start_time' => ['required', 'date_format:H:i'],
        'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        'location' => ['nullable', 'string', 'max:255'],
        'notes' => ['nullable', 'string'],
        'status' => ['required', 'in:scheduled,completed,cancelled'],
    ]);

    // Jadwal individu lama tetap menggunakan periode dan anggota semula.
    if (!$isDepartmentSchedule) {
        $validated['management_period_id'] = $dutySchedule->management_period_id;
        $validated['department_id'] = null;
        $validated['management_member_id'] = $dutySchedule->management_member_id;
    } else {
        $department = Department::where(function ($query) use ($dutySchedule) {
            $query->where('is_active', true)
                ->orWhere('id', $dutySchedule->department_id);
        })->findOrFail($validated['department_id']);

        $hasMembers = ManagementMember::where(
            'management_period_id',
            $validated['management_period_id']
        )
            ->where('department_id', $department->id)
            ->where('is_active', true)
            ->whereHas('member', function ($query) {
                $query->where('membership_status', 'active');
            })
            ->exists();

        if (!$hasMembers) {
            return back()->withInput()->withErrors([
                'department_id' =>
                    'Departemen ini belum memiliki anggota aktif pada periode tersebut.',
            ]);
        }

        $validated['management_member_id'] = null;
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
