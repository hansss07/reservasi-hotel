<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kamar;
use App\Models\Pesan;
use App\Models\Reservasi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        
        $totalUsers = User::count();
        $totalKamar= Kamar::count();
        $jumlahPesan = Pesan::count();
        $ReservasiAktif = Reservasi::where('status', 'dikonfirmasi')
        ->where('tgl_check_in', '<=', Carbon::now()) // Check-in sudah dimulai
        ->where('tgl_check_out', '>=', Carbon::now()) // Check-out belum selesai
        ->count();
        $PendapatanBulanan = Pembayaran::whereMonth('created_at', now()->month)->sum('jumlah_pembayaran');
        $PendapatanBulanan = Pembayaran::where('status_pembayaran', 'berhasil')
        ->whereMonth('tgl_pembayaran', now()->month)
        ->whereYear('tgl_pembayaran', now()->year)
        ->sum('jumlah_pembayaran');


        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'totalKamar' => $totalKamar,
            'ReservasiAktif' => $ReservasiAktif,
            'PendapatanBulanan' => $PendapatanBulanan,
            'jumlahPesan' => $jumlahPesan,
            'title' => 'Dashboard Admin'
        ]);
        
    }
    public function profil()
    {
    $user = auth()->user(); // Mendapatkan data user yang sedang login
    return view('admin.profil', compact('user'))->with(['title' => 'Profil Saya']); // Mengirim data ke view
    }

    public function editProfil()
    {
        // Ambil data user yang sedang login
        $user = Auth::user();

        // Tampilkan view edit profil dan kirim data user
        return view('admin.edit', compact('user'))->with(['title'=>'Edit Profil']);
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

    return redirect()->route('admin.profil')->with('success', 'Profil berhasil diperbarui.');
    }
}
