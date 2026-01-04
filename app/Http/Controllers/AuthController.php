<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
//REGISTER
    public function create()
    {
        return view('register.register');
    }

    public function store(Request $request)
    {
        // validasi
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
        ]);

        // simpan ke database
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login_user')->with('success', 'Register berhasil!');
    }

//LOGIN USERS
    public function login(Request $request)
    {
        // validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // proses login
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            $user = Auth::user();//untuk ambiluser yang login

            session(['name' => $user->name]);//agar simpen username login untuk di navbar

            return redirect('/dashboard_user')->with('success','Welcome');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ]);
    }

//LOGIN ADMINS
    public function admins(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('admins')->attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            $admin = Auth::guard('admins')->user();//untuk ambiluser yang login

            session(['name' => $admin->name]);//agar simpen username login untuk di navbar

            return redirect('/dashboard_admin');
        }

        return back()->withErrors(['email' => 'Login admin gagal']);
    }

//LOGOUT ADMIN & USER
    public function logout(Request $request)
    {
        Auth::logout(); // logout user / admin aktif

        $request->session()->invalidate(); // hapus session
        $request->session()->regenerateToken(); // token baru

        return redirect('/login_user');
    }

}

