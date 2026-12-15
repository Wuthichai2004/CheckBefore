<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use App\Models\Inspection;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $branch = Auth::user()->branch;
        $branchId = $branch->id;

        $activeVehicleIds = Vehicle::where('branch_id', $branchId)
            ->where('is_active', true)
            ->pluck('id');

        $checkedActiveToday = $activeVehicleIds->isEmpty()
            ? 0
            : Inspection::where('branch_id', $branchId)
                ->whereIn('vehicle_id', $activeVehicleIds)
                ->whereDate('inspected_at', today())
                ->distinct('vehicle_id')
                ->count('vehicle_id');

        return view('branch.dashboard', [
            'branch' => $branch,
            'activeVehicles' => $activeVehicleIds->count(),
            'uncheckedToday' => max(0, $activeVehicleIds->count() - $checkedActiveToday),
            'inspectorCount' => User::role('inspector')->where('branch_id', $branchId)->where('is_active', true)->count(),
            'todayCount' => Inspection::where('branch_id', $branchId)->whereDate('inspected_at', today())->count(),
            'recentInspections' => Inspection::where('branch_id', $branchId)
                ->with(['vehicle', 'user'])
                ->latest('inspected_at')
                ->limit(8)
                ->get(),
        ]);
    }
}
