<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kamar;
use App\Models\Pesan;
use App\Models\Reservasi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function LaporanUser(){
        return view('admin.laporan.user.index', [
            'title' => 'Laporan Data User'
        ]);
    }
    public function cetakUser(Request $request)
    {
        $jenisUser = $request->input('jenis_user');

        // Filter data berdasarkan pilihan jenis user
        if ($jenisUser === 'admin') {
            $users = User::where('role', 'admin')->get();
        } elseif ($jenisUser === 'customer') {
            $users = User::where('role', 'customer')->get();
        } else {
            $users = User::all(); // Semua user
        }

        // Kirim data ke view laporan cetak
        return view('admin.laporan.user.cetakuser', compact('users', 'jenisUser'));
    }

    public function LaporanKamar(){
        return view('admin.laporan.kamar.index', [
            'title' => 'Laporan Data Kamar'
        ]);
    }

    public function cetakKamar(Request $request)
    {
        // Ambil input dari form
        $statusKamar = $request->input('status');

        // Filter berdasarkan status kamar
        if ($statusKamar === 'tersedia') {
            $kamar = Kamar::where('status', 'tersedia')->get();
        } elseif ($statusKamar === 'sudah dipesan') {
            $kamar = Kamar::where('status', 'sudah dipesan')->get();
        } elseif ($statusKamar === 'perbaikan') {
            $kamar = Kamar::where('status', 'perbaikan')->get();
        } else {
            $kamar = Kamar::all(); // Semua data kamar
        }

        // Return view atau PDF (bisa digenerate dengan library seperti DomPDF)
        return view('admin.laporan.kamar.cetakkamar', compact('kamar', 'statusKamar'));
    }

    public function LaporanReservasi(){
        return view('admin.laporan.reservasi.index', [
            'title' => 'Laporan Data Reservasi'
        ]);
    }


    public function cetakReservasi(Request $request)
    {
    // Ambil input status reservasi
    $statusReservasi = $request->input('status_reservasi');

    // Validasi input
    if (empty($statusReservasi)) {
        return back()->with('error', 'Status reservasi harus dipilih.');
    }

    // Jika 'all' dipilih, ambil semua data reservasi
    if ($statusReservasi === 'all') {
        $reservasis = Reservasi::all();
        $statusTitle = "Semua Status";
    } else {
        // Jika filter status tertentu dipilih
        $reservasis = Reservasi::where('status', $statusReservasi)->get();
        $statusTitle = ucfirst($statusReservasi);
    }

    // Jika data kosong, beri pesan
    if ($reservasis->isEmpty()) {
        return back()->with('error', 'Tidak ada data reservasi dengan status tersebut.');
    }
    // Return view cetak laporan
    return view('admin.laporan.reservasi.cetakreservasi', compact('reservasis', 'statusReservasi'));
    }

    public function LaporanPembayaran(){
        return view('admin.laporan.pembayaran.index', [
            'title' => 'Laporan Data Pembayaran'
        ]);
    }

    public function cetakPembayaran(Request $request)
{
    // Ambil input status pembayaran
    $statusPembayaran = $request->input('status_pembayaran');

    // Validasi input
    if (!in_array($statusPembayaran, ['berhasil', 'dibatalkan'])) {
        return back()->with('error', 'Status pembayaran tidak valid.');
    }

    // Ambil data pembayaran berdasarkan status
    $pembayarans = Pembayaran::where('status_pembayaran', $statusPembayaran)->get();

    // Jika status berhasil, hitung total uang keseluruhan
    $totalUang = $statusPembayaran === 'berhasil' ? $pembayarans->sum('jumlah_pembayaran') : 0;

    // Jika data kosong, beri pesan
    if ($pembayarans->isEmpty()) {
        return back()->with('error', 'Tidak ada data pembayaran dengan status ' . $statusPembayaran . '.');
    }

    // Return view cetak laporan pembayaran
    return view('admin.laporan.pembayaran.cetakbayar', compact('pembayarans', 'totalUang', 'statusPembayaran'));
    }

    public function laporanPesan()
    {
        $pesan = Pesan::whereNotNull('tanggapan')->get();
         
        return view('admin.laporan.pesan.index', compact('pesan'))->with(['title' => 'Data Ulasan']);

    }

    public function cetakPesan()
    {
        $pesan = Pesan::whereNotNull('tanggapan')->get(); 

    // Load view untuk laporan cetak pesan
    return view('admin.laporan.pesan.cetakpesan', compact('pesan'))->with(['title' => 'Laporan Data Ulasan']);
    }
}
