<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KrsController extends Controller
{
    public function index()
    {
        $mataKuliahs = MataKuliah::all();

        $krs = Krs::with('mataKuliah')
            ->where('user_id', Auth::id())
            ->get();

        return view('krs.index', compact('mataKuliahs', 'krs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
        ]);

        Krs::firstOrCreate([
            'user_id' => Auth::id(),
            'mata_kuliah_id' => $request->mata_kuliah_id,
            'tahun_ajaran' => '2026/2027',
            'semester' => 1,
        ]);

        return redirect()->route('krs.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan ke KRS.');
    }

    public function destroy(Krs $kr)
    {
        if ($kr->user_id !== Auth::id()) {
            abort(403);
        }

        $kr->delete();

        return redirect()->route('krs.index')
            ->with('success', 'Mata kuliah berhasil dihapus dari KRS.');
    }
}