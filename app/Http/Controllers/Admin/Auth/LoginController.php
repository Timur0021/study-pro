<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Throwable;

class LoginController extends Controller
{
    public function loginPage(): View
    {
        return view('admin.auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();

            $admin = Admin::query()
                ->where(function ($query) use ($data) {
                    $query->where('name', $data['login'])
                        ->orWhere('email', $data['login']);
                })
                ->first();

            if (!$admin || !Hash::check($data['password'], $admin->password)) {
                return back()->withErrors([
                    'login' => 'Неправильний логін або пароль.',
                ])->withInput($request->only('login'));
            }

            Auth::guard('admin')->login($admin);

            $request->session()->regenerate();

            return redirect()->route('admin.index');
        } catch (Throwable $exception) {
            return back()->withErrors([
                'email' => 'Сталася помилка при вході',
            ]);
        }
    }
}
