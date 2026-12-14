<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManagementPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class ManagementPeriodController extends Controller
{
    public function index(): View
    {
        $periods = ManagementPeriod::withCount('managementMembers')
            ->orderByDesc('start_date')
            ->paginate(10);

        return view('admin.management-periods.index', compact('periods'));
    }

    public function create(): View
    {
        return view('admin.management-periods.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:management_periods,name'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $activate = $request->boolean('is_active');

        if ($activate) {
            ManagementPeriod::query()->update(['is_active' => false]);
        }

        $validated['is_active'] = $activate;

        ManagementPeriod::create($validated);

        return redirect()
            ->route('admin.management-periods.index')
            ->with('success', 'Periode kepengurusan berhasil ditambahkan.');
    }

    public function edit(ManagementPeriod $managementPeriod): View
    {
        return view('admin.management-periods.edit', compact('managementPeriod'));
    }

    public function update(
        Request $request,
        ManagementPeriod $managementPeriod
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('management_periods', 'name')
                    ->ignore($managementPeriod->id),
            ],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $activate = $request->boolean('is_active');

        if ($activate) {
            ManagementPeriod::where('id', '!=', $managementPeriod->id)
                ->update(['is_active' => false]);
        }

        $validated['is_active'] = $activate;

        $managementPeriod->update($validated);

        return redirect()
            ->route('admin.management-periods.index')
            ->with('success', 'Periode kepengurusan berhasil diperbarui.');
    }

    public function destroy(
        ManagementPeriod $managementPeriod
    ): RedirectResponse {
        if ($managementPeriod->managementMembers()->exists()
            || $managementPeriod->dutySchedules()->exists()) {
            return back()->with(
                'error',
                'Periode tidak dapat dihapus karena sudah memiliki data terkait.'
            );
        }

        $managementPeriod->delete();

        return redirect()
            ->route('admin.management-periods.index')
            ->with('success', 'Periode kepengurusan berhasil dihapus.');
    }
}