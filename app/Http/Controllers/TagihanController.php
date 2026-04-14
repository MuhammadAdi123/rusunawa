<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\Penghuni;
use Illuminate\Http\Request;

class TagihanController extends Controller
{
    // TAMPIL DATA
    public function index()
    {
        $tagihans = Tagihan::with('penghuni')->get();
        return view('admin.tagihan.index', compact('tagihans'));
    }

    // FORM TAMBAH
    public function create()
    {
        $penghunis = Penghuni::all();
        return view('admin.tagihan.create', compact('penghunis'));
    }

    // SIMPAN
    public function store(Request $request)
    {
        $request->validate([
            'penghuni_id' => 'required',
            'bulan' => 'required',
            'tahun' => 'required',
            'jatuh_tempo' => 'required|date'
        ]);

        Tagihan::create([
            'penghuni_id' => $request->penghuni_id,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'sewa' => $request->sewa ?? 0,
            'air' => $request->air ?? 0,
            'listrik' => $request->listrik ?? 0,
            'lain_lain' => $request->lain_lain ?? 0,
            'total' => 0, // auto dari model
            'status' => 'belum',
            'jatuh_tempo' => $request->jatuh_tempo
        ]);

        return redirect()->route('tagihan.index')->with('success', 'Tagihan berhasil dibuat');
    }

    // EDIT
    public function edit($id)
    {
        $tagihan = Tagihan::findOrFail($id);
        $penghunis = Penghuni::all();

        return view('admin.tagihan.edit', compact('tagihan', 'penghunis'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $tagihan = Tagihan::findOrFail($id);

        $tagihan->update([
            'penghuni_id' => $request->penghuni_id,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'sewa' => $request->sewa ?? 0,
            'air' => $request->air ?? 0,
            'listrik' => $request->listrik ?? 0,
            'lain_lain' => $request->lain_lain ?? 0,
            'jatuh_tempo' => $request->jatuh_tempo
        ]);

        return redirect()->route('tagihan.index')->with('success', 'Tagihan berhasil diupdate');
    }

    // HAPUS
    public function destroy($id)
    {
        Tagihan::destroy($id);
        return redirect()->route('tagihan.index')->with('success', 'Tagihan dihapus');
    }
}