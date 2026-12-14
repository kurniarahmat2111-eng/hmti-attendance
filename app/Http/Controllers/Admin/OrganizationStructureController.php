<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\ManagementMember;
use App\Models\ManagementPeriod;
use Illuminate\View\View;

class OrganizationStructureController extends Controller
{
    public function index(): View
    {
        $activePeriod = ManagementPeriod::where('is_active', true)
            ->first();

        $coreMembers = collect();
        $departments = collect();
        $bureau = null;

        if ($activePeriod) {
            $coreMembers = ManagementMember::with([
                'member',
                'position',
            ])
                ->where('management_period_id', $activePeriod->id)
                ->where('is_active', true)
                ->whereHas('position', function ($query) {
                    $query->where('category', 'core');
                })
                ->get()
                ->sortBy('position.name')
                ->values();

            $departments = Department::where('is_active', true)
                ->where('name', '!=', 'Biro Rumah Tangga')
                ->with([
                    'managementMembers' => function ($query) use ($activePeriod) {
                        $query->with([
                            'member',
                            'position',
                        ])
                            ->where('management_period_id', $activePeriod->id)
                            ->where('is_active', true)
                            ->orderBy('position_id');
                    },
                ])
                ->orderBy('name')
                ->get();

            $bureau = Department::where('name', 'Biro Rumah Tangga')
                ->with([
                    'managementMembers' => function ($query) use ($activePeriod) {
                        $query->with([
                            'member',
                            'position',
                        ])
                            ->where('management_period_id', $activePeriod->id)
                            ->where('is_active', true)
                            ->orderBy('position_id');
                    },
                ])
                ->first();
        }

        return view('admin.organization-structure.index', compact(
            'activePeriod',
            'coreMembers',
            'departments',
            'bureau'
        ));
    }
}