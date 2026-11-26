<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, remember: true)) {
            $request->session()->regenerate();

            $redirect = $request->input('redirect');

            if ($redirect && ! str_contains($redirect, 'livewire')) {
                return redirect()->to($redirect);
            }

            $user = Auth::user();
            if ($user->organizer) {
                return redirect()->route('organizer.dashboard');
            }

            if (! $user->isOnboarded()) {
                return redirect()->route('onboarding.attendee');
            }

            return redirect()->route('home');
        }

        return back()->withErrors(['email' => 'These credentials do not match our records.'])->withInput();
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'account_type' => ['nullable', 'string', 'in:attendee,organizer'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);

        $accountType = $data['account_type'] ?? 'attendee';

        if ($accountType === 'organizer') {
            return redirect()->route('onboarding.organizer');
        }

        return redirect()->route('onboarding.attendee');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
