<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    public function __construct(public bool $flash = true) {}

    public function render(): View
    {
        return view('layouts.app');
    }
}
