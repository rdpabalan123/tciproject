<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;

class MemberController extends Controller
{
    public function showRegistrationForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:members,email',
            'phone'      => 'nullable|string|max:20',
            'registration_data' => 'nullable|array',
        ]);

        $registrationData = $validated['registration_data'] ?? [];

        $member = Member::create([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'] ?? null,
            'registration_data' => $registrationData,
            'membership_status' => 'active',
        ]);

        // TODO: Generate auto_id, send notifications, etc.

        return redirect()->route('member.register.form')->with('success', 'Registration successful!');
    }
}
