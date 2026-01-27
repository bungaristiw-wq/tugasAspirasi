<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    // tampilkan form aspirasi
    public function form()
    {
        return view('siswa.form');
    }

    // simpan aspirasi ke database
    public function simpan(Request $request)
    {
        // validasi
        $request->validate([
            'isi' => 'required',
            'kategori' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('aspirasi','public');
        }

        Aspirasi::create([
            'user_id' => Auth::id(),
            'kategori' => $request->kategori,
            'isi' => $request->isi,
            'foto' => $foto,
            'status' => 'Diajukan'
        ]);

        return redirect()->route('siswa.histori')
                         ->with('success','Aspirasi berhasil dikirim');
    }

    // lihat histori aspirasi
    public function histori()
    {
        $data = Aspirasi::where('user_id', Auth::id())
                        ->latest()
                        ->get();

        return view('siswa.histori', compact('data'));
    }
}
