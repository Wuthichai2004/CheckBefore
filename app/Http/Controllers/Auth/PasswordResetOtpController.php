<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PasswordResetOtpController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }
}
