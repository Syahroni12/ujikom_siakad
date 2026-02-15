<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jadwal_akademik;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use App\Models\Pengampu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// use Illuminate\Http\Request;
class DashboardController extends Controller
{
    public function dashboard_dosen(Request $request)
    {
        $title = "Dashboard Dosen";
        $dosen = auth()->user()->dosen;

        // Ambil semua matkul yang diampu
        $kodeMatkul = Pengampu::where('nip', $dosen->nip)
            ->pluck('kode_mk');

        // Hitung total matkul
        $totalMatkul = $kodeMatkul->count();

        // Ambil jadwal hari ini
        $hariIni = now()->locale('id')->dayName;

        $jadwalHariIni = Jadwal_akademik::with(['matakuliah', 'ruangan'])
            ->whereIn('kode_mk', $kodeMatkul)
            ->where('hari', $hariIni)
            ->get();

        // Total jadwal
        $totalJadwal = Jadwal_akademik::whereIn('kode_mk', $kodeMatkul)->count();

        return view('dashboard.dashboard_dosen', compact(
            'totalMatkul',
            'totalJadwal',
            'jadwalHariIni',
            'hariIni',
            'title'
        ));
    }

    public function dashboard_mahasiswa(Request $request)
    {
        $title = "Dashboard Mahasiswa";
        if ($request->user()?->role !== 'mahasiswa') {
            return redirect()->route('404');
        }

        $nim = auth()->user()->mahasiswa->nim;

        // Ambil KRS mahasiswa
        $krs = Krs::with('matakuliah')
            ->where('nim', $nim)
            ->get();

        // Hitung total matkul
        $totalMatkul = $krs->count();

        // Hitung total SKS
        $totalSks = $krs->sum(function ($item) {
            return $item->matakuliah->sks ?? 0;
        });

        // Jadwal hari ini
        $hariIni = now()->locale('id')->dayName;

        $kodeMatkul = $krs->pluck('kode_mk');

        $jadwalHariIni = Jadwal_akademik::with(['matakuliah', 'ruangan'])
            ->whereIn('kode_mk', $kodeMatkul)
            ->where('hari', $hariIni)
            ->orderBy('jam_mulai')
            ->get();

        return view('dashboard.dashboard_mhs', compact(
            'totalMatkul',
            'totalSks',
            'jadwalHariIni',
            'hariIni',
            'title'
        ));
    }

    public function dashboard_admin()
    {

        return view('dashboard.dashboard_admin', [
            'totalDosen' => Dosen::count(),
            'totalMahasiswa' => Mahasiswa::count(),
            'totalMatkul' => Matakuliah::count(),
            'totalJadwal' => Jadwal_akademik::count(),
            // 'dosenTerbaru' => Dosen::latest()->take(5)->get(),
            "title" => "Dashboard Admin"
        ]);
    }
}
