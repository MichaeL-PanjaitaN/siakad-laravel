<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensis = Absensi::with(['mahasiswa', 'mataKuliah'])
            ->latest('tanggal')
            ->paginate(10);

        return view('absensi.index', compact('absensis'));
    }

    public function create()
    {
        $mahasiswas = Mahasiswa::orderBy('nama')->get();
        $mataKuliahs = MataKuliah::orderBy('nama')->get();

        return view('absensi.create', compact('mahasiswas', 'mataKuliahs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah_id' => [
                'required',
                'exists:mata_kuliahs,id',
                Rule::unique('absensis')->where(fn ($query) => $query
                    ->where('mahasiswa_id', $request->mahasiswa_id)
                    ->where('tanggal', $request->tanggal)),
            ],
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Absensi::create($validated);

        return redirect()->route('absensi.index')
            ->with('success', 'Absensi berhasil ditambahkan.');
    }

    public function edit(Absensi $absensi)
    {
        $mahasiswas = Mahasiswa::orderBy('nama')->get();
        $mataKuliahs = MataKuliah::orderBy('nama')->get();

        return view('absensi.edit', compact(
            'absensi',
            'mahasiswas',
            'mataKuliahs'
        ));
    }

    public function update(Request $request, Absensi $absensi)
    {
        $validated = $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah_id' => [
                'required',
                'exists:mata_kuliahs,id',
                Rule::unique('absensis')->where(fn ($query) => $query
                    ->where('mahasiswa_id', $request->mahasiswa_id)
                    ->where('tanggal', $request->tanggal))
                    ->ignore($absensi->id),
            ],
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $absensi->update($validated);

        return redirect()->route('absensi.index')
            ->with('success', 'Absensi berhasil diperbarui.');
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();

        return redirect()->route('absensi.index')
            ->with('success', 'Absensi berhasil dihapus.');
    }
}