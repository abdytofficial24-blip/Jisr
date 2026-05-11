<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $throttleKey = 'admin-login:'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            return back()
                ->withErrors(['password' => 'Too many attempts. Please try again in a minute.'])
                ->withInput();
        }

        RateLimiter::hit($throttleKey, 60);

        $expected = (string) config('admin.password');

        if ($expected === '' || ! hash_equals($expected, (string) $request->input('password'))) {
            return back()
                ->withErrors(['password' => 'Invalid password.'])
                ->withInput();
        }

        $request->session()->put('admin.authed', true);

        $intended = $request->session()->pull('admin.intended');
        if (is_string($intended) && $intended !== '') {
            return redirect()->to($intended);
        }

        return redirect()->route('admin.jobs.index');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin.authed');

        return redirect()->route('home');
    }
}
