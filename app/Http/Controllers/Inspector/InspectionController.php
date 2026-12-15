<?php

namespace App\Http\Controllers\Inspector;

use App\Http\Controllers\Controller;
use App\Models\Form;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class InspectionController extends Controller
{
    public function create(Form $form): View
    {
        Gate::authorize('inspect', $form);

        return view('inspector.inspect', ['form' => $form]);
    }
}
