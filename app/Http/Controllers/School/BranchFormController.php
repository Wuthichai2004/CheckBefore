<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class BranchFormController extends Controller
{
    public function index(): View
    {
        return view('school.branch-forms');
    }
}
