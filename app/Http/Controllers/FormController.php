<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FormController extends Controller
{
    public function index(): View
    {
        return view('forms.index');
    }

    public function create(): View
    {
        return view('forms.builder', ['form' => null]);
    }

    public function edit(Form $form): View
    {
        Gate::authorize('update', $form);

        return view('forms.builder', ['form' => $form]);
    }

    public function show(Form $form): View
    {
        Gate::authorize('view', $form);

        return view('forms.show', [
            'form' => $form->load('categories.items'),
        ]);
    }
}
