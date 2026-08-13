<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Pesan;
use App\Models\Reservasi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $kamarTersedia = Kamar::where('status', 'tersedia')->count();

    // Jumlah reservasi dikonfirmasi milik user ini
    $reservasiDikonfirmasi = Reservasi::where('id_user', $userId)
                            ->where('status', 'dikonfirmasi')
                            ->count();

    // Jumlah pembayaran dengan status berhasil milik user ini
    $pembayaranBerhasil = Pembayaran::whereHas('reservasi', function ($query) use ($userId) {
                            $query->where('id_user', $userId);
                        })
                        ->where('status_pembayaran', 'berhasil')
                        ->count();

    return view('customer.dashboard', compact('kamarTersedia', 'reservasiDikonfirmasi', 'pembayaranBerhasil'))->with(['title' => 'Dashboard Customer']);
    }

    public function profil()
    {
        $user = auth()->user(); // Mendapatkan data user yang sedang login
        return view('customer.profil.index', compact('user'))->with(['title' => 'Profil Saya']); // Mengirim data ke view
    }

    public function editProfil()
    {
        // Ambil data user yang sedang login
        $user = Auth::user();

        // Tampilkan view edit profil dan kirim data user
        return view('customer.profil.edit', compact('user'))->with(['title'=>'Edit Profil']);
    }

    public function updateProfil(Request $request)
    {
    $user = auth()->user(); // Mendapatkan user yang sedang login

    // Validasi data input
    $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|email|unique:user,email,' . $user->id, // Email harus unik kecuali milik user sendiri
        'hp' => 'required|string|min:10|max:13',
        'password' => 'nullable|min:6|confirmed', // Password opsional
    ]);

    // Update data user
    $user->update([
        'nama' => $request->nama,
        'email' => $request->email,
        'hp' => $request->hp,
        'password' => $request->password ? Hash::make($request->password) : $user->password, // Update password hanya jika diisi
    ]);

    return redirect()->route('customer.profil.index')->with('success', 'Profil berhasil diperbarui.');
    }

}
