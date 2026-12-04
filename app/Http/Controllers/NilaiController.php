<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NilaiController extends Controller
{
    public function index()
    {
        $nilais = Nilai::with(['mahasiswa', 'mataKuliah'])
            ->latest()->paginate(10);

        return view('nilai.index', compact('nilais'));
    }

    public function create()
    {
        $mahasiswas = Mahasiswa::all();
        $mataKuliahs = MataKuliah::all();

        return view('nilai.create', compact('mahasiswas', 'mataKuliahs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah_id' => [
                'required',
                'exists:mata_kuliahs,id',
                Rule::unique('nilais')->where(
                    fn ($query) => $query->where('mahasiswa_id', $request->mahasiswa_id)
                ),
            ],
            'nilai_tugas' => 'required|numeric|between:0,100',
            'nilai_uts' => 'required|numeric|between:0,100',
            'nilai_uas' => 'required|numeric|between:0,100',
        ]);

        $data['nilai_akhir'] = ($data['nilai_tugas'] * 0.3)
            + ($data['nilai_uts'] * 0.3)
            + ($data['nilai_uas'] * 0.4);

        $data['grade'] = $this->grade($data['nilai_akhir']);

        Nilai::create($data);

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai mahasiswa berhasil ditambahkan.');
    }

    public function edit(Nilai $nilai)
    {
        $mahasiswas = Mahasiswa::all();
        $mataKuliahs = MataKuliah::all();

        return view('nilai.edit', compact('nilai', 'mahasiswas', 'mataKuliahs'));
    }

    public function update(Request $request, Nilai $nilai)
    {
        $data = $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah_id' => [
                'required',
                'exists:mata_kuliahs,id',
                Rule::unique('nilais')->where(
                    fn ($query) => $query->where('mahasiswa_id', $request->mahasiswa_id)
                )->ignore($nilai->id),
            ],
            'nilai_tugas' => 'required|numeric|between:0,100',
            'nilai_uts' => 'required|numeric|between:0,100',
            'nilai_uas' => 'required|numeric|between:0,100',
        ]);

        $data['nilai_akhir'] = ($data['nilai_tugas'] * 0.3)
            + ($data['nilai_uts'] * 0.3)
            + ($data['nilai_uas'] * 0.4);

        $data['grade'] = $this->grade($data['nilai_akhir']);

        $nilai->update($data);

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai mahasiswa berhasil diperbarui.');
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai mahasiswa berhasil dihapus.');
    }

    private function grade($nilai)
    {
        if ($nilai >= 85) return 'A';
        if ($nilai >= 75) return 'B';
        if ($nilai >= 65) return 'C';
        if ($nilai >= 50) return 'D';

        return 'E';
    }
}