<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegistrasiController extends Controller
{

    public function showRegisterForm(){
        return view('register.index', [
            'title' => 'Registrasi'
        ]);
    }
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:user',
            'password' => 'required|min:6',
            'hp' => 'required|min:10|max:13',
        ]);

    User::create([
        'nama' => $request->nama,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'hp' => $request->hp,
        'role' => 'customer', // Tambahkan secara eksplisit jika role tidak dimasukkan
    ]);

    return redirect()->route('login')->with('success', 'Akun berhasil didaftarkan.');
    }
}
