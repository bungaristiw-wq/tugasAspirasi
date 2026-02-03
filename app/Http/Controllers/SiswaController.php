<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    // tampilkan form aspirasi (tambah)
    public function form()
    {
        return view('siswa.form');
    }

    // simpan aspirasi
    public function simpan(Request $request)
    {
        $request->validate([
            'kategori' => 'required',
            'isi'      => 'required',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('aspirasi','public');
        }

        Aspirasi::create([
            'user_id'  => Auth::id(),
            'kategori' => $request->kategori,
            'isi'      => $request->isi,
            'foto'     => $foto,
            'status'   => 'Diajukan'
        ]);

        return redirect()->route('siswa.histori')
                         ->with('success','Aspirasi berhasil dikirim');
    }

    // histori aspirasi siswa
    public function histori()
    {
        $data = Aspirasi::where('user_id', Auth::id())
                        ->latest()
                        ->get();

        return view('siswa.histori', compact('data'));
    }

    // =========================
    // ====== TAMBAHAN =========
    // =========================

    // form edit aspirasi
    public function edit($id)
    {
        $a = Aspirasi::where('id', $id)
                     ->where('user_id', Auth::id())
                     ->firstOrFail();

        return view('siswa.form', compact('a'));
    }

    // update aspirasi
    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori' => 'required',
            'isi'      => 'required',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $a = Aspirasi::where('id', $id)
                     ->where('user_id', Auth::id())
                     ->firstOrFail();

        $foto = $a->foto;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('aspirasi','public');
        }

        $a->update([
            'kategori' => $request->kategori,
            'isi'      => $request->isi,
            'foto'     => $foto
        ]);

        return redirect()->route('siswa.histori')
                         ->with('success','Aspirasi berhasil diperbarui');
    }

    // hapus aspirasi
    public function hapus($id)
    {
        $a = Aspirasi::where('id', $id)
                     ->where('user_id', Auth::id())
                     ->firstOrFail();

        $a->delete();

        return redirect()->route('siswa.histori')
                         ->with('success','Aspirasi berhasil dihapus');
    }
}
