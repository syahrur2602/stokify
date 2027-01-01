<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user && !$user->is_active && Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withErrors(['email' => 'Akunmu dinonaktifkan. Hubungi admin.'])
                ->onlyInput('email');
        }

        // ... artinya bongkar isi arraynya
        if(Auth::attempt([...$credentials, 'is_active' => true])) {
            $request->session()->regenerate();

            // sementara redirect ke product index dulu karena dashboard utama belum dibuat
            return redirect()->route('product.index');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah'
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
