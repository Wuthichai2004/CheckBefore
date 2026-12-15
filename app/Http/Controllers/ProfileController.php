<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('profile.edit');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', Password::defaults(), 'confirmed'],
        ], [], [
            'current_password' => 'รหัสผ่านปัจจุบัน',
            'password' => 'รหัสผ่านใหม่',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('password_saved', 'เปลี่ยนรหัสผ่านเรียบร้อยแล้ว');
    }

    public function updatePhone(Request $request): RedirectResponse
    {
        $rawPhone = trim((string) $request->input('phone', ''));
        $normalized = $rawPhone === '' ? null : (User::normalizePhone($rawPhone) ?? $rawPhone);
        $request->merge(['phone' => $normalized]);

        $validated = $request->validate([
            'phone' => ['nullable', 'regex:/^0\d{8,9}$/', Rule::unique('users', 'phone')->ignore($request->user()->id)],
        ], [
            'phone.regex' => 'กรุณากรอกเบอร์โทรศัพท์ให้ถูกต้อง (เช่น 0812345678)',
        ], [
            'phone' => 'เบอร์โทรศัพท์',
        ]);

        $request->user()->update([
            'phone' => $validated['phone'],
        ]);

        return back()->with('phone_saved', 'บันทึกเบอร์โทรศัพท์เรียบร้อยแล้ว');
    }
}
