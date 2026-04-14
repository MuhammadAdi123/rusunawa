<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PenghuniController extends Controller
{
    // TAMPIL DATA
    public function index()
    {
        $penghunis = Penghuni::with('user')->get();
        return view('admin.penghuni.index', compact('penghunis'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('admin.penghuni.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'no_kamar' => 'required',
            'lantai' => 'required|integer'
        ]);

        // BUAT USER
        $user = User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'penghuni'
        ]);

        // BUAT DATA PENGHUNI
        Penghuni::create([
            'user_id' => $user->id,
            'nama' => $request->nama,
            'no_kamar' => $request->no_kamar,
            'lantai' => $request->lantai,
            'status' => 'aktif'
        ]);

        return redirect()->route('penghuni.index')->with('success', 'Data berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit($id)
    {
        $penghuni = Penghuni::findOrFail($id);
        return view('admin.penghuni.edit', compact('penghuni'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $penghuni = Penghuni::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'no_kamar' => 'required',
            'lantai' => 'required|integer'
        ]);

        // UPDATE PENGHUNI
        $penghuni->update([
            'nama' => $request->nama,
            'no_kamar' => $request->no_kamar,
            'lantai' => $request->lantai,
        ]);

        // UPDATE USER
        $penghuni->user->update([
            'name' => $request->nama
        ]);

        return redirect()->route('penghuni.index')->with('success', 'Data berhasil diupdate');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        $penghuni = Penghuni::findOrFail($id);

        // hapus user juga
        $penghuni->user->delete();

        return redirect()->route('penghuni.index')->with('success', 'Data berhasil dihapus');
    }
}
