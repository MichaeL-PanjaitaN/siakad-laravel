<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Nilai;
use Illuminate\Http\Request;

class TranskripController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswas = Mahasiswa::orderBy('nama')->get();

        $mahasiswa = null;
        $nilais = collect();
        $totalSks = 0;
        $totalBobot = 0;
        $ipk = 0;

        if ($request->filled('mahasiswa_id')) {
            $mahasiswa = Mahasiswa::findOrFail($request->mahasiswa_id);

            $nilais = Nilai::with('mataKuliah')
                ->where('mahasiswa_id', $mahasiswa->id)
                ->get();

            foreach ($nilais as $nilai) {
                $sks = $nilai->mataKuliah->sks;
                $bobot = match ($nilai->grade) {
                    'A' => 4,
                    'B' => 3,
                    'C' => 2,
                    'D' => 1,
                    default => 0,
                };

                $totalSks += $sks;
                $totalBobot += $sks * $bobot;
            }

            $ipk = $totalSks > 0 ? $totalBobot / $totalSks : 0;
        }

        return view('transkrip.index', compact(
            'mahasiswas',
            'mahasiswa',
            'nilais',
            'totalSks',
            'ipk'
        ));
    }
}