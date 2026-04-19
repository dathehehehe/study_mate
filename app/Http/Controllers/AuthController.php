<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // form login
    public function showLogin() {
        return view('auth.login');
    }

    // form register
    public function showRegister() {
        return view('auth.register');
    }

    // xử lý register
    public function register(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect('/login')->with('success', 'Đăng ký thành công');
    }

    // xử lý login
    public function login(Request $request) {
        if(Auth::attempt($request->only('email', 'password'))) {
            return redirect('/');
        }

        return back()->with('error', 'Sai tài khoản hoặc mật khẩu');
    }

    // logout
    public function logout() {
        Auth::logout();
        return redirect('/login');
    }
}
