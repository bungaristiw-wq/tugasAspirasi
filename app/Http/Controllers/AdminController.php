<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;

class AdminController extends Controller
{
    // dashboard admin
    public function dashboard()
    {
        $data = Aspirasi::latest()->get();
        return view('admin.dashboard', compact('data'));
    }

    // detail aspirasi
    public function detail($id)
    {
        $a = Aspirasi::findOrFail($id);
        return view('admin.detail', compact('a'));
    }

    // update status & umpan balik
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required',
            'umpan_balik' => 'required'
        ]);

        Aspirasi::where('id', $id)->update([
            'status' => $request->status,
            'umpan_balik' => $request->umpan_balik
        ]);

        return redirect()->route('admin.dashboard')
                         ->with('success','Aspirasi berhasil diperbarui');
    }
}
