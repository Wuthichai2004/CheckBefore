<?php

namespace App\Http\Controllers;

use App\Models\Inspection;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class InspectionController extends Controller
{
    public function index(): View
    {
        return view('inspections.index');
    }

    public function show(Inspection $inspection): View
    {
        return $this->renderInspectionView($inspection, 'inspections.show');
    }

    public function print(Inspection $inspection): View
    {
        return $this->renderInspectionView($inspection, 'inspections.print');
    }

    protected function renderInspectionView(Inspection $inspection, string $view): View
    {
        Gate::authorize('view', $inspection);

        $inspection->load(['school', 'branch', 'vehicle', 'user', 'answers']);

        return view($view, [
            'inspection' => $inspection,
            'groups' => $inspection->answers->groupBy('category_name'),
        ]);
    }
}
