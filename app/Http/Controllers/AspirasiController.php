<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    // tampilkan form kirim aspirasi
    public function create()
    {
        return view('aspirasi.create');
    }

    // simpan aspirasi
    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required',
            'isi'      => 'required',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = null;

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('aspirasi', 'public');
        }



        Aspirasi::create([
            'user_id'  => auth()->id(),
            'kategori' => $request->kategori,   // ini yang tadi bikin error
            'isi'      => $request->isi,
            'foto'     => $path,
            'status'   => 'Diajukan',
        ]);

        return redirect()->route('siswa.histori')
    ->with('success', 'Aspirasi berhasil dikirim');

    }
    
}
