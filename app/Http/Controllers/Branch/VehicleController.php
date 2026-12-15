<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(): View
    {
        return view('branch.vehicles');
    }
}
