<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pembayaran = Pembayaran::whereHas('reservasi', function($query) {
            $query->where('id_user', Auth::id());
        })->get();

        return view('customer.pembayaran.index', compact('pembayaran'));
    }

    public function adminIndex()
    {
        // Mengambil semua pembayaran dengan nama user
        $pembayaran = Pembayaran::with('reservasi.user')->get();

        return view('admin.pembayaran.index', compact('pembayaran'))->with(['title' => 'Manajemen Pembayaran']);
    }

    public function bayar($id_reservasi)
    {
        $reservasi = Reservasi::findOrFail($id_reservasi);

        // Mengambil data user/customer yang sedang login
        $customer = Auth::user();

        return view('customer.pembayaran.create', compact('reservasi', 'customer'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id_reservasi)
    {
        //Ambil data reservasi berdasarkan ID
        $reservasi = Reservasi::findOrFail($id_reservasi);

        // Pastikan reservasi milik user yang sedang login
        if ($reservasi->id_user != Auth::id()) {
            return redirect()->route('reservasi.index')->with('error', 'Anda tidak memiliki akses ke reservasi ini.');
        }

        // Tampilkan form pembayaran dengan data reservasi dan customer
        return view('customer.pembayaran.create', compact('reservasi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'metode_pembayaran' => 'required',
            'jumlah_pembayaran' => 'required',
            'tgl_pembayaran' => 'required|date',
            'bukti_pembayaran' => 'nullable|image|mimes:jpeg,jpg,png,jpeg,gif|max:2048',
        ]);

        $bukti_pembayaran = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $bukti_pembayaran = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        }

        Pembayaran::create([
            'id_reservasi' => $request->id_reservasi,
            'metode_pembayaran' => $request->metode_pembayaran,
            'jumlah_pembayaran' => $request->jumlah_pembayaran,
            'tgl_pembayaran' => $request->tgl_pembayaran,
            'bukti_pembayaran' => $bukti_pembayaran,
            'status_pembayaran' => 'pending', // Status awal pending
        ]);

        // Ubah status reservasi menjadi "pending" karena pembayaran belum dikonfirmasi
        $reservasi = Reservasi::findOrFail($request->id_reservasi);
        $reservasi->status = 'pending';
        $reservasi->save();

        return redirect()->route('customer.pembayaran.index')->with('success', 'Pembayaran berhasil dilakukan, menunggu konfirmasi admin.');
    }

    public function konfirmasi($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->status_pembayaran = 'berhasil';
        $pembayaran->save();

        // Ubah status reservasi menjadi "dikonfirmasi"
        $reservasi = $pembayaran->reservasi;
        $reservasi->status = 'dikonfirmasi';
        $reservasi->save();

        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    public function batal($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->status_pembayaran = 'gagal';
        $pembayaran->save();

        // Ubah status reservasi menjadi "dibatalkan"
        $reservasi = $pembayaran->reservasi;
        $reservasi->status = 'dibatalkan';
        $reservasi->save();

        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran dibatalkan dan reservasi dibatalkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
