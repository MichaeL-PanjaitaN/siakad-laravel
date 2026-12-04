<?php

namespace App\Http\Controllers;

use App\Models\JadwalKuliah;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class JadwalKuliahController extends Controller
{
    public function index()
    {
        $jadwals = JadwalKuliah::with('mataKuliah')
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->paginate(10);

        return view('jadwal-kuliah.index', compact('jadwals'));
    }

    public function create()
    {
        $mataKuliahs = MataKuliah::all();
        return view('jadwal-kuliah.create', compact('mataKuliahs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruangan' => 'required|max:100',
        ]);

        JadwalKuliah::create($data);

        return redirect()->route('jadwal-kuliah.index')
            ->with('success', 'Jadwal kuliah berhasil ditambahkan.');
    }

    public function edit(JadwalKuliah $jadwal_kuliah)
    {
        $mataKuliahs = MataKuliah::all();

        return view('jadwal-kuliah.edit', [
            'jadwal' => $jadwal_kuliah,
            'mataKuliahs' => $mataKuliahs,
        ]);
    }

    public function update(Request $request, JadwalKuliah $jadwal_kuliah)
    {
        $data = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruangan' => 'required|max:100',
        ]);

        $jadwal_kuliah->update($data);

        return redirect()->route('jadwal-kuliah.index')
            ->with('success', 'Jadwal kuliah berhasil diperbarui.');
    }

    public function destroy(JadwalKuliah $jadwal_kuliah)
    {
        $jadwal_kuliah->delete();

        return redirect()->route('jadwal-kuliah.index')
            ->with('success', 'Jadwal kuliah berhasil dihapus.');
    }
}