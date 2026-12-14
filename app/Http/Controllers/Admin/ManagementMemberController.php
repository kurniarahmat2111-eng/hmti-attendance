<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\ManagementMember;
use App\Models\ManagementPeriod;
use App\Models\Member;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class ManagementMemberController extends Controller
{
    public function index(): View
    {
        $managementMembers = ManagementMember::with([
            'managementPeriod',
            'member',
            'position',
            'department',
        ])->latest()->paginate(10);

        return view(
            'admin.management-members.index',
            compact('managementMembers')
        );
    }

    public function create(): View
    {
        $periods = ManagementPeriod::orderByDesc('start_date')->get();

        $members = Member::where('membership_status', 'active')
            ->orderBy('name')
            ->get();

        $positions = Position::where('is_active', true)
            ->orderBy('name')
            ->get();

        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.management-members.create', compact(
            'periods',
            'members',
            'positions',
            'departments'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'management_period_id' => [
                'required',
                'exists:management_periods,id',
            ],
            'member_id' => [
                'required',
                'exists:members,id',
            ],
            'unit_category' => [
                'required',
                'in:core,department,bureau',
            ],
            'department_id' => [
                'nullable',
                'exists:departments,id',
            ],
            'position_id' => [
                'required',
                'exists:positions,id',
            ],
            'appointment_date' => [
                'nullable',
                'date',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        $this->validateOrganizationPlacement($validated);

        $duplicate = ManagementMember::where(
            'management_period_id',
            $validated['management_period_id']
        )->where(
            'member_id',
            $validated['member_id']
        )->exists();

        if ($duplicate) {
            return back()->withInput()->withErrors([
                'member_id' =>
                    'Anggota tersebut sudah terdaftar pada periode kepengurusan ini.',
            ]);
        }

        $validated['department_id'] =
            $validated['unit_category'] === 'core'
                ? null
                : $validated['department_id'];

        unset($validated['unit_category']);

        $validated['is_active'] = $request->boolean('is_active');

        ManagementMember::create($validated);

        return redirect()
            ->route('admin.management-members.index')
            ->with('success', 'Anggota pengurus berhasil ditambahkan.');
    }

    public function edit(ManagementMember $managementMember): View
    {
        $periods = ManagementPeriod::orderByDesc('start_date')->get();

        $members = Member::orderBy('name')->get();

        $positions = Position::orderBy('name')->get();

        $departments = Department::orderBy('name')->get();

        return view('admin.management-members.edit', compact(
            'managementMember',
            'periods',
            'members',
            'positions',
            'departments'
        ));
    }

    public function update(
        Request $request,
        ManagementMember $managementMember
    ): RedirectResponse {
        $validated = $request->validate([
            'management_period_id' => [
                'required',
                'exists:management_periods,id',
            ],
            'member_id' => [
                'required',
                'exists:members,id',
            ],
            'unit_category' => [
                'required',
                'in:core,department,bureau',
            ],
            'department_id' => [
                'nullable',
                'exists:departments,id',
            ],
            'position_id' => [
                'required',
                'exists:positions,id',
            ],
            'appointment_date' => [
                'nullable',
                'date',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        $this->validateOrganizationPlacement($validated);

        $duplicate = ManagementMember::where(
            'management_period_id',
            $validated['management_period_id']
        )
            ->where('member_id', $validated['member_id'])
            ->where('id', '!=', $managementMember->id)
            ->exists();

        if ($duplicate) {
            return back()->withInput()->withErrors([
                'member_id' =>
                    'Anggota tersebut sudah terdaftar pada periode kepengurusan ini.',
            ]);
        }

        $validated['department_id'] =
            $validated['unit_category'] === 'core'
                ? null
                : $validated['department_id'];

        unset($validated['unit_category']);

        $validated['is_active'] = $request->boolean('is_active');

        $managementMember->update($validated);

        return redirect()
            ->route('admin.management-members.index')
            ->with('success', 'Data anggota pengurus berhasil diperbarui.');
    }

    private function validateOrganizationPlacement(array $validated): void
    {
        $category = $validated['unit_category'];

        $position = Position::findOrFail($validated['position_id']);

        if ($position->category !== $category) {
            throw ValidationException::withMessages([
                'position_id' =>
                    'Jabatan tidak sesuai dengan unit organisasi yang dipilih.',
            ]);
        }

        $departmentId = $validated['department_id'] ?? null;

        if ($category === 'core') {
            if ($departmentId !== null) {
                throw ValidationException::withMessages([
                    'department_id' =>
                        'Unit Inti tidak memerlukan pilihan departemen atau biro.',
                ]);
            }

            return;
        }

        if (!$departmentId) {
            throw ValidationException::withMessages([
                'department_id' =>
                    'Silakan pilih departemen atau biro terlebih dahulu.',
            ]);
        }

        $department = Department::findOrFail($departmentId);

        if ($category === 'bureau' && $department->name !== 'Biro Rumah Tangga') {
            throw ValidationException::withMessages([
                'department_id' =>
                    'Unit Biro hanya dapat menggunakan Biro Rumah Tangga.',
            ]);
        }

        if ($category === 'department' && $department->name === 'Biro Rumah Tangga') {
            throw ValidationException::withMessages([
                'department_id' =>
                    'Biro Rumah Tangga harus menggunakan kategori Biro.',
            ]);
        }
    }

    public function destroy(
        ManagementMember $managementMember
    ): RedirectResponse {
        if ($managementMember->dutySchedules()->exists()) {
            return back()->with(
                'error',
                'Penempatan tidak dapat dihapus karena sudah digunakan dalam jadwal piket.'
            );
        }

        $managementMember->delete();

        return redirect()
            ->route('admin.management-members.index')
            ->with('success', 'Anggota pengurus berhasil dihapus.');
    }
}