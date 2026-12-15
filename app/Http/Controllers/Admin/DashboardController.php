<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Form;
use App\Models\Inspection;
use App\Models\School;
use App\Models\Vehicle;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'schoolCount' => School::count(),
            'activeSchoolCount' => School::where('is_active', true)->count(),
            'branchCount' => Branch::withoutGlobalScopes()->count(),
            'vehicleCount' => Vehicle::withoutGlobalScopes()->count(),
            'centralFormCount' => Form::withoutGlobalScopes()->central()->count(),
            'inspectionToday' => Inspection::withoutGlobalScopes()->whereDate('inspected_at', today())->count(),
            'inspectionMonth' => Inspection::withoutGlobalScopes()
                ->whereYear('inspected_at', now()->year)
                ->whereMonth('inspected_at', now()->month)
                ->count(),
            'schools' => School::withCount(['branches', 'vehicles', 'users', 'inspections'])
                ->orderBy('name')
                ->get(),
        ]);
    }
}
