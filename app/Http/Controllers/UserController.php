<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function indexAdmin()
    {
        $admin = User::where('role', 'admin')->get();
        return view('admin.user.admin.index', compact('admin'))->with(['title' => 'Data Admin']);
    }

    public function createAdmin()
    {
        return view('admin.user.admin.create')->with(['title' => 'Tambah User']);
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:user',
            'password' => 'required|min:6|confirmed',
            'hp' => 'required|min:10|max:13',
        ]);

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'hp' => $request->hp,
            'role' => 'admin',
        ]);

        return redirect()->route('admin.user.admin.index')->with('success', 'Admin berhasil ditambahkan.');
    }

    public function editAdmin($id)
    {
        $admin = User::findOrFail($id);
        return view('admin.user.admin.edit', compact('admin'))->with(['title' => 'Edit User']);
    }

    public function updateAdmin(Request $request, $id)
    {
        $admin = User::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:user,email,' . $admin->id,
            'password' => 'nullable|min:6|confirmed',
            'hp' => 'required|min:10|max:13'
        ]);

        $admin->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'hp' => $request->hp,
            'password' => $request->password ? Hash::make($request->password) : $admin->password,
        ]);

        return redirect()->route('admin.user.admin.index')->with('success', 'Admin berhasil diperbarui.');
    }

    public function destroyAdmin($id)
    {
        $admin = User::findOrFail($id);
        $admin->delete();

        return redirect()->route('admin.user.admin.index')->with('success', 'Admin berhasil dihapus.');
    }

    public function indexCustomer()
    {
        $customer = User::where('role', 'customer')->get();
        return view('admin.user.customer.index', compact('customer'))->with(['title' => 'Data Customer']);
    }

    // Hapus data customer
    public function destroyCustomer($id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        $customer->delete();
        return redirect()->route('admin.user.customer.index')->with('success', 'Customer berhasil dihapus.');
    }
}
