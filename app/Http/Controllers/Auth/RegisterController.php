<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'fname' => ['required', 'string', 'max:100'],
            'lname' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
            'terms' => ['accepted'],
        ]);

        $user = User::create([
            'name' => trim($validated['fname'].' '.$validated['lname']),
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'farmer',
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('farmer.dashboard');
    }
}
