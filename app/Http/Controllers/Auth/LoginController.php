<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login'); // Вернуть форму логина
    }

    public function login(Request $request)
    {
        $this->validateLogin($request); // Валидация данных

        if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
            return redirect()->route('admin'); // Редирект для обычных пользователей
        }

        // Ошибка при логине
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    protected function validateLogin(Request $request)
    {
        // Добавьте свои правила валидации, если нужно
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
    }
}

