<?php

namespace App\Http\Controllers\Inspector;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FormController extends Controller
{
    public function index(): View
    {
        $branch = Auth::user()->branch;

        $forms = $branch
            ? $branch->forms()->active()->withCount(['categories', 'items'])->orderBy('name')->get()
            : collect();

        return view('inspector.forms', [
            'branch' => $branch,
            'forms' => $forms,
        ]);
    }
}
