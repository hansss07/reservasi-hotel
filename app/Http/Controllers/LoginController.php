<?php

namespace App\Http\Controllers;

use App\Models\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm(){
        return view('login.index', [
            'title' => 'login'
        ]);
    }

    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
        $role = Auth::user()->role;

        // Arahkan berdasarkan role
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'customer') {
            return redirect()->route('customer.dashboard');
        }
    }

    return back()->withErrors(['email' => 'Email atau password salah.']);
    }

}
