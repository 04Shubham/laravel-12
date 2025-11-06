<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class AuthController extends Controller
{
    // Show Login Form
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Handle Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'=> 'required|email',
            'password'=>'required'
        ]);

        if(Auth::attempt($credentials))
        {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }
        return back()->withError([
            'email'=>'The provided credebtails do not match our records.',
        ]);
    }

    // show registation form
    public function showRegistationForm()
    {
        return view('auth.register');
    }

    // handle registation form
    public function Registation(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:256',
            'email'=> 'required|email|max:256|unique:users',
            'password'=>'required|string|min:8|confirmed'
        ]);

        $user= User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)
        ]);

        Auth::login($user);

        return redirect('/dashboard');
    }


    public  function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regeneratetoken();
        return redirect('/');
    }
}
