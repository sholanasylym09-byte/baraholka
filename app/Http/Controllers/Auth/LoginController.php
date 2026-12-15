<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\LoginAttemptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request, LoginAttemptService $attempts)
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        $ip = $request->ip();
        if ($attempts->isBlocked($data['email'], $ip)) {
            throw ValidationException::withMessages(['email' => 'Слишком много попыток. Повторите через 10 минут.']);
        }
        if (!Auth::attempt($data, $request->boolean('remember'))) {
            $attempts->failed($data['email'], $ip);
            throw ValidationException::withMessages(['email' => 'Неверный логин или пароль.']);
        }
        $attempts->passed($data['email'], $ip);
        $request->session()->regenerate();
        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}