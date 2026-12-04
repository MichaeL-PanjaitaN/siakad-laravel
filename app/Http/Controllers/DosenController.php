<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::latest()->paginate(10);

        return view('dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nidn' => 'required|max:20|unique:dosens,nidn',
            'nama' => 'required|max:255',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'nullable|max:20',
            'program_studi' => 'required|max:255',
        ]);

        Dosen::create($data);

        return redirect()->route('dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function edit(Dosen $dosen)
    {
        return view('dosen.edit', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $data = $request->validate([
            'nidn' => ['required', 'max:20', Rule::unique('dosens', 'nidn')->ignore($dosen->id)],
            'nama' => 'required|max:255',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'nullable|max:20',
            'program_studi' => 'required|max:255',
        ]);

        $dosen->update($data);

        return redirect()->route('dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->delete();

        return redirect()->route('dosen.index')
            ->with('success', 'Data dosen berhasil dihapus.');
    }
}   