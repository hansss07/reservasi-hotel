<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Kamar;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->role == 'admin') {

            // Data reservasi untuk admin
            $reservasis = Reservasi::with(['kamar', 'user'])->get(); 
            dd($reservasis);// Semua reservasi
            return view('admin.reservasi.index', [
                'title' => 'Manajemen Reservasi',
                'reservasis' => $reservasis
                
            ]);
        } elseif (auth()->user()->role == 'customer') {
            // Data reservasi untuk customer
            $reservasi = Reservasi::with('kamar')
                ->where('id_user', auth()->id()) // Hanya reservasi milik customer
                ->get();


                $reservasi->map(function ($item) {
                    $checkIn = Carbon::parse($item->tgl_check_in);
                    $checkOut = Carbon::parse($item->tgl_check_out);
        
                    $days = $checkOut->diffInDays($checkIn); // Menghitung jumlah hari
                    $item->total_harga = $item->kamar->harga * $days; // Harga kamar x jumlah hari
        
                    return $item;
                });
            return view('customer.reservasi.index', [
                'title' => 'Reservasi Saya',
                'reservasis' => $reservasi
            ]);
        }
    
        return redirect()->route('error')->with('message', 'Anda tidak memiliki akses.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id_kamar)
    {
        // Ambil data kamar berdasarkan ID
    $kamar = Kamar::findOrFail($id_kamar);
    
    // Ambil data customer yang sedang login
    $customer = Auth::user();

    // Tampilkan form reservasi dengan data kamar dan customer
    return view('customer.reservasi.create', compact('kamar', 'customer'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tgl_check_in' => 'required|date',
            'tgl_check_out' => 'required|date|after_or_equal:tgl_check_in',
            'id_kamar' => 'required|exists:kamar,id', // Validasi ID kamar
        ]);

        $reservasi = new Reservasi();
        $reservasi->id_user = auth()->id(); // Ambil ID user yang sedang login
        $reservasi->id_kamar = $request->id_kamar;
        $reservasi->tgl_check_in = $request->tgl_check_in;
        $reservasi->tgl_check_out = $request->tgl_check_out;
        $reservasi->status = 'pending';
        $reservasi->save();

        // Ubah status kamar menjadi "sudah dipesan" sementara
        $kamar = Kamar::findOrFail($request->id_kamar);
        $kamar->status = 'sudah dipesan';
        $kamar->save();

        return redirect()->route('customer.reservasi.index')->with('success', 'Reservasi berhasil dibuat, menunggu konfirmasi admin.');
    }

    // Admin mengonfirmasi reservasi
    public function konfirmasi($id)
    {
        $reservasi = Reservasi::findOrFail($id);
        $reservasi->status = 'dikonfirmasi';
        $reservasi->save();

        return redirect()->route('admin.reservasi.index')->with('success', 'Reservasi berhasil dikonfirmasi.');
    }

    public function batal($id)
    {
        $reservasi = Reservasi::findOrFail($id);

        // Ubah status reservasi menjadi dibatalkan
        $reservasi->status = 'dibatalkan';
        $reservasi->save();

        // Ubah status kamar menjadi tersedia
        $kamar = Kamar::findOrFail($reservasi->id_kamar);
        $kamar->status = 'tersedia';
        $kamar->save();

        return redirect()->route('admin.reservasi.index')->with('success', 'Reservasi berhasil dibatalkan dan kamar tersedia kembali.');
    }

    public function batalreservasi($id)
    {
    // Cari data reservasi berdasarkan ID
    $reservasi = Reservasi::findOrFail($id);

    // Pastikan reservasi milik user yang sedang login
    if ($reservasi->id_user != Auth::id()) {
        return redirect()->route('customer.reservasi.index')->with('error', 'Anda tidak memiliki akses untuk membatalkan reservasi ini.');
    }

    // Update status reservasi menjadi 'dibatalkan'
    $reservasi->status = 'dibatalkan';
    $reservasi->save();

    // Update status kamar menjadi 'tersedia'
    $kamar = $reservasi->kamar;
    $kamar->status = 'tersedia';
    $kamar->save();
    return redirect()->route('customer.reservasi.index')->with('success', 'Reservasi berhasil dibatalkan.');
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
            
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reservasi = Reservasi::findOrFail($id);

        // Pastikan hanya reservasi milik customer yang sedang login yang bisa dihapus
        if ($reservasi->id_user != auth()->id()) {
            return redirect()->route('customer.reservasi.index')->with('error', 'Anda tidak memiliki akses untuk menghapus reservasi ini.');
        }

        // Pastikan hanya reservasi dengan status dibatalkan yang dapat dihapus
        if ($reservasi->status != 'dibatalkan') {
            return redirect()->route('customer.reservasi.index')->with('error', 'Hanya reservasi yang dibatalkan yang dapat dihapus.');
        }

        // Hapus reservasi dari database
        $reservasi->delete();

        return redirect()->route('customer.reservasi.index')->with('success', 'Reservasi berhasil dihapus.');
    }

    public function updateStatusKamar()
    {
        // Ambil semua reservasi yang sudah check-out
        $reservasis = Reservasi::where('tgl_check_out', '<=', Carbon::now())
        ->where('status', 'dikonfirmasi') // Status reservasi yang valid
        ->get();

        foreach ($reservasis as $reservasi) {
        // Ubah status kamar menjadi tersedia
        $kamar = $reservasi->kamar;
        if ($kamar) {
            $kamar->status = 'tersedia';
            $kamar->save();
        }

        // Opsional: Ubah status reservasi jika diperlukan
        $reservasi->status = 'selesai';
        $reservasi->save();
        }
    }
}
