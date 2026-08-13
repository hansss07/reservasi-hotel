<?php

namespace App\Http\Controllers;

use App\Models\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PesanController extends Controller
{

    public function index()
    {
        $pesan = Pesan::whereNull('tanggapan')->get(); // Ambil pesan tanpa tanggapan
        return view('admin.pesan.index', compact('pesan'))->with(['title' => 'Data Pesan Customer']);
    }

    public function show($id)
    {
        $pesan = Pesan::findOrFail($id);
        return view('admin.pesan.show', compact('pesan'));
    }

    public function tanggapan(Request $request, $id)
    {
        $request->validate([
            'tanggapan' => 'required|string',
        ]);
    
        // Ambil pesan berdasarkan ID
        $pesan = Pesan::findOrFail($id);
    
        // Update dengan tanggapan yang diberikan
        $pesan->tanggapan = $request->tanggapan;
        $pesan->save();

        return redirect()->route('admin.pesan.index')->with('success', 'Tanggapan berhasil dikirim!');
    }

    public function listTanggapan()
    {
        $pesan = Pesan::whereNotNull('tanggapan')->get(); // Ambil pesan yang sudah ada tanggapannya
        return view('ulasan', compact('pesan'))->with(['title' => 'Ulasan']); // Kirim data pesan ke view 'ulasan.blade.php'
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'pesan' => 'required|string',
        ]);
    
        Pesan::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'pesan' => $request->pesan,
        ]);
    
        return back()->with('success', 'Pesan Anda berhasil dikirim!');
    }
}