<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
            'login' => $data['login'],
            'password' => Hash::make($data['password']),
            'fio' => $data['fio'],
            'phone' => $data['phone'],
            'email' => $data['email'],
        ]);

        Auth::login($user);
        return redirect()->route('cabinet')->with('success', 'Регистрация успешно завершена!');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();

        if ($data['login'] === 'Admin26' && $data['password'] === 'Demo20') {
            Auth::logout();
            session(['is_admin' => true]);
            return redirect()->route('admin.panel');
        }

        $user = User::where('login', $data['login'])->first();
        if ($user && Hash::check($data['password'], $user->password)) {
            session()->forget('is_admin');
            Auth::login($user);
            return redirect()->route('cabinet');
        }

        return back()->withErrors(['login' => 'Неверный логин или пароль. Проверьте введенные данные.'])->withInput();
    }

    public function logout()
    {
        Auth::logout();
        session()->forget('is_admin');
        return redirect()->route('login');
    }
}
