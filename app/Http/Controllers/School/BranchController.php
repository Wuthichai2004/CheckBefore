<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class BranchController extends Controller
{
    public function index(): View
    {
        return view('school.branches');
    }
}
