<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Form;
use App\Models\Inspection;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $school = Auth::user()->school;

        return view('school.dashboard', [
            'school' => $school,
            'branchCount' => Branch::count(),
            'activeBranchCount' => Branch::where('is_active', true)->count(),
            'vehicleCount' => Vehicle::where('is_active', true)->count(),
            'inspectorCount' => User::role('inspector')->where('school_id', $school->id)->where('is_active', true)->count(),
            'formCount' => Form::active()->count(),
            'todayCount' => Inspection::whereDate('inspected_at', today())->count(),
            'monthCount' => Inspection::whereYear('inspected_at', now()->year)
                ->whereMonth('inspected_at', now()->month)
                ->count(),
            'recentInspections' => Inspection::with(['branch', 'vehicle', 'user'])
                ->latest('inspected_at')
                ->limit(8)
                ->get(),
        ]);
    }
}
