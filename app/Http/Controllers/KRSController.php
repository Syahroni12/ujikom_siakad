<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class KRSController extends Controller
{
    public function index(Request $request)
    {
        $title = "Kartu Rencana Studi (KRS)";


        $search = $request->query('search');

        $mahasiswa = Mahasiswa::query();
        if ($search) {
            $mahasiswa->where('Nama', 'like', '%' . $search . '%')
                ->orWhere('nim', 'like', '%' . $search . '%')
                ->orWhere('Alamat', 'like', '%' . $search . '%')
                ->orWhere('Semester', 'like', '%' . $search . '%')
                ->orWhereHas('golongan', function ($q) use ($search) {
                    $q->where('nama_gol', 'like', '%' . $search . '%');
                });
        }

        $mahasiswa = $mahasiswa->paginate(30);


        return view('krs', compact('title', 'mahasiswa'));
    }


    public function show($nim)
    {
        $title = "Kelola KRS";

        $mahasiswa = Mahasiswa::where('nim', $nim)->firstOrFail();

        $krs = Krs::with('matakuliah')
            ->where('nim', $nim)
            ->get();

        $matakuliah = Matakuliah::where('semester', $mahasiswa->Semester)
            ->get();

        $totalSks = $krs->sum(
            fn($item)
            => $item->matakuliah->sks ?? 0
        );

        return view(
            'admin.krs.show',
            compact('title', 'mahasiswa', 'krs', 'matakuliah', 'totalSks')
        );
    }

    public function store(Request $request, $nim)
    {
        $request->validate([
            'kode_mk' => 'required'
        ]);

        $cek = Krs::where('nim', $nim)
            ->where('kode_mk', $request->kode_mk)
            ->exists();

        if (!$cek) {
            Krs::create([
                'nim' => $nim,
                'kode_mk' => $request->kode_mk
            ]);
        } else {
            Alert::error('Gagal', 'Mata kuliah sudah ada di KRS');
            return redirect()->back();
        }

        return redirect()->back();
    }

    // ======================
    // DELETE KRS
    // ======================
    public function destroy($id)
    {
        Krs::findOrFail($id)->delete();
        Alert::success('Berhasil', 'KRS berhasil dihapus');
        return redirect()->back();
    }


    public function detail($nim)
    {
        $title = "Detail KRS Mahasiswa";

        $mahasiswa = Mahasiswa::where('nim', $nim)->firstOrFail();

        $krs = Krs::with('matakuliah')
            ->where('nim', $nim)
            ->get();

        $totalSks = $krs->sum(
            fn($item)
            => $item->matakuliah->sks ?? 0
        );

        return view(
            'admin.krs.detail',
            compact('title', 'mahasiswa', 'krs', 'totalSks')
        );
    }


    public function krs_mhs(Request $request)
    {
        $title = "KRS Saya";

        $nim = auth()->user()->mahasiswa->nim;

        $semester = $request->query('semester');

        $krsQuery = Krs::with('matakuliah')
            ->where('nim', $nim);

        // Filter semester jika ada
        if ($semester) {
            $krsQuery->whereHas('matakuliah', function ($q) use ($semester) {
                $q->where('semester', $semester);
            });
        }

        $krs = $krsQuery->get();

        $totalSks = $krs->sum(
            fn($item) => $item->matakuliah->sks ?? 0
        );

        // Ambil daftar semester unik untuk dropdown
        $semesterList = Krs::with('matakuliah')
            ->where('nim', $nim)
            ->get()
            ->pluck('matakuliah.semester')
            ->unique()
            ->sort();

        return view(
            'mahasiswa.krs',
            compact('title', 'krs', 'totalSks', 'semester', 'semesterList')
        );
    }
}
