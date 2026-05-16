<?php

namespace App\Http\controller;
use Illuminate\Http\Request;
class LoginController extends controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
    public function loginUser(Request $request)
    {
        $credentials = $request->only('email','password');
        if (auth()->attempt($credentials)){
            return redirect()->route('dashboard')->with('succes','Login successful.');
        }
        return back()->withErrors(['email'=>'Invalid credentials']);
    }
}