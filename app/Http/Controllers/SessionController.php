<?php

namespace App\Http\Controllers;

class SessionController extends Controller
{
    public function store()
    {
        $credentials = request()->validate([
            'email'    => ['required', 'email', 'max:255'],
            'password' => ['required'],
        ]);

        $remember = request()->boolean('remember-me');

        if (auth()->attempt($credentials, $remember)) {
            request()->session()->regenerate();

            return redirect()->intended('/')->with([
                'flash'   => 'success',
                'message' => 'Signed in!',
            ]);
        }

        return back()->withErrors([
            'email' => 'Your credentials could not be verified.',
        ]);
    }

    public function destroy()
    {
        auth()->logout();

        return redirect('/')->with([
            'flash'   => 'success',
            'message' => 'Logged Out!',
        ]);
    }
}