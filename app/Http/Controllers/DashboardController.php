<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use App\Models\Pengumuman;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMahasiswa = Mahasiswa::count();
        $totalDosen = Dosen::count();
        $totalMataKuliah = MataKuliah::count();
        $totalPengumuman = Pengumuman::count();
        $totalNilai = Nilai::count();

        $totalHadir = Absensi::where('status', 'Hadir')->count();
        $totalIzin = Absensi::where('status', 'Izin')->count();
        $totalSakit = Absensi::where('status', 'Sakit')->count();
        $totalAlpa = Absensi::where('status', 'Alpa')->count();

        $mahasiswaPerAngkatan = Mahasiswa::select(
                'angkatan',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('angkatan')
            ->orderBy('angkatan')
            ->get();

        $pengumumanTerbaru = Pengumuman::latest('tanggal')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalMahasiswa',
            'totalDosen',
            'totalMataKuliah',
            'totalPengumuman',
            'totalNilai',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlpa',
            'mahasiswaPerAngkatan',
            'pengumumanTerbaru'
        ));
    }
}