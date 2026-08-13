<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Kamar;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->updateStatusKamar();

        $kamar = Kamar::all(); // Ambil semua data kamar
        return view('admin.kamar.index', compact('kamar'))->with('title', 'Data Kamar');
    }

    public function updateStatusKamar()
    {
        // Ambil semua reservasi dengan waktu check-out yang sudah lewat
        $reservasis = Reservasi::where('tgl_check_out', '<=', Carbon::now())
        ->where('status', 'dikonfirmasi') // Pastikan status reservasi valid
        ->get();

        foreach ($reservasis as $reservasi) {
        // Ubah status kamar menjadi "tersedia"
        $kamar = $reservasi->kamar;
        if ($kamar && $kamar->status != 'tersedia') {
            $kamar->status = 'tersedia';
            $kamar->save();
        }

        // Opsional: Ubah status reservasi menjadi "selesai"
        $reservasi->status = 'selesai';
        $reservasi->save();
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kamar.tambah')->with('title', 'Tambah Kamar');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'nomor_kamar' => 'required',
            'type_kamar' => 'required',
            'harga' => 'required',
            'status' => 'required|in:tersedia,sudah dipesan,perbaikan',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validasi file foto
        ]);

        if ($request->hasFile('foto')) {
            // Menyimpan foto di folder storage/app/public/kamar
            $path = $request->file('foto')->store('kamar', 'public');
            // Simpan path relatif (hapus public/)
            $validateData['foto'] = str_replace('public/', '', $path);
        }

        Kamar::create($validateData);

        return redirect()->route('admin.kamar.index')->with('success', 'Data kamar berhasil ditambahkan.');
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
    public function edit(Kamar $kamar)
    {
        return view('admin.kamar.edit', compact('kamar'))->with('title', 'Edit Kamar');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kamar $kamar)
    {
        $validatedData = $request->validate([
            'nomor_kamar' => 'required|unique:kamar,nomor_kamar,' . $kamar->id,
            'type_kamar' => 'required|in:single,double,suite',
            'harga' => 'required|integer',
            'status' => 'required|in:tersedia,sudah dipesan,perbaikan',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Update foto jika ada
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('kamar', 'public');
            $validatedData['foto'] = $path;
        }

        $kamar->update($validatedData);

        return redirect()->route('admin.kamar.index')->with('success', 'Data kamar berhasil diperbarui.');
    }
 

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kamar $kamar)
    {
        if ($kamar->foto) {
            \Storage::disk('public')->delete($kamar->foto);
        }
        $kamar->delete();

        return redirect()->route('admin.kamar.index')->with('success', 'Data kamar berhasil dihapus.');
    }

    public function lihatkamar(Request $request)
    {
        $query = Kamar::where('status', 'tersedia');

        if ($request->has('type_kamar') && $request->type_kamar != '') {
            $query->where('type_kamar', $request->type_kamar);
        }
    
        $kamarTersedia = $query->get();
        $types = ['single', 'double', 'suite']; // Daftar tipe kamar
    
        return view('customer.kamar.index', compact('kamarTersedia', 'types'));
    
    }
}
