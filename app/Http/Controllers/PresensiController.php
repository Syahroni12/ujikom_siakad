<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jadwal_akademik;
use App\Models\Krs;
use Illuminate\Http\Request;
use App\Models\Pengampu;
use App\Models\PresensiAkademik;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use App\Models\Presensi_akademik;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class PresensiController extends Controller
{
    // =========================
    // REKAP PRESENSI
    // =========================
    public function index(Request $request)
    {
        $title = "Rekap Presensi";

        $nip = auth()->user()->dosen->nip;

        $kodeMatkul = Pengampu::where('nip', $nip)
            ->pluck('kode_mk');
        // dd($kodeMatkul);
        $presensi = Presensi_akademik::with(['mahasiswa', 'matakuliah'])
            ->whereIn('kode_mk', $kodeMatkul)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view(
            'dosen.presensi.index',
            compact('title', 'presensi')
        );
    }

    // =========================
    // PILIH MATAKULIAH
    // =========================
    public function pilihMatkul(Request $request)
    {
        $title = "Pilih Mata Kuliah";

        $nip = auth()->user()->dosen->nip;

        $matkul = Jadwal_akademik::with('matakuliah')
            ->where('nip', $nip)
            ->get();

        return view(
            'dosen.presensi.pilih_matkul',
            compact('title', 'matkul')
        );
    }

    // =========================
    // FORM INPUT PRESENSI
    // =========================
    public function create($kode_mk, Request $request)
    {
        $title = "Input Presensi";
        $nip = auth()->user()->dosen->nip;

        // Validasi keamanan
        $cek = Pengampu::where('nip', $nip)
            ->where('kode_mk', $kode_mk)
            ->exists();

        if (!$cek) {
            abort(403);
        }

        $mahasiswa = Krs::with('mahasiswa')
            ->where('kode_mk', $kode_mk)
            ->get();


        return view(
            'dosen.presensi.create',
            compact('mahasiswa', 'kode_mk', 'title')
        );
    }

    // =========================
    // SIMPAN PRESENSI
    // =========================
    public function store(Request $request)
    {
        foreach ($request->nim as $i => $nim) {

            Presensi_akademik::create([
                'hari' => $request->hari,
                'tanggal' => $request->tanggal,
                'nim' => $nim,
                'kode_mk' => $request->kode_mk,
                'status' => $request->status[$i]
            ]);
        }

        return redirect()->route('presensi.index')
            ->with('success', 'Presensi berhasil disimpan');
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $title = "Edit Presensi";
        $presensi = Presensi_akademik::findOrFail($id);

        return view(
            'dosen.presensi.edit',
            compact('title', 'presensi')
        );
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $presensi = Presensi_akademik::findOrFail($id);

        $presensi->update([
            'status' => $request->status
        ]);

        return redirect()->route('presensi.index')
            ->with('success', 'Presensi berhasil diupdate');
    }


    public function presensiMahasiswa()
    {
        $title = "Presensi Saya";

        $nim = auth()->user()->mahasiswa->nim;

        $hariIni = now()->locale('id')->dayName;
        $tanggal = now()->toDateString();

        // Ambil matkul yang diambil mahasiswa
        $kodeMatkul = Krs::where('nim', $nim)
            ->pluck('kode_mk');

        // Ambil jadwal hari ini
        $jadwal = Jadwal_akademik::with('matakuliah')
            ->whereIn('kode_mk', $kodeMatkul)
            ->where('hari', $hariIni)
            ->get();

        return view(
            'mahasiswa.presensi',
            compact('jadwal', 'tanggal', 'title')
        );
    }

    public function presensiMahasiswaStore(Request $request, $id_jadwal)
    {
        $jadwal = Jadwal_akademik::findOrFail($id_jadwal);

        $nim = auth()->user()->mahasiswa->nim;

        // Cegah double presensi
        $cek = Presensi_akademik::where('nim', $nim)
            ->where('kode_mk', $jadwal->kode_mk)
            ->where('tanggal', now()->toDateString())
            ->exists();

        if ($cek) {
            return back()->with('error', 'Sudah presensi hari ini');
        }

        Presensi_akademik::create([
            'hari' => $jadwal->hari,
            'tanggal' => now()->toDateString(),
            'nim' => $nim,
            'kode_mk' => $jadwal->kode_mk,
            'nip' => $jadwal->nip, // 🔥 dari jadwal
            'status' => 'Hadir'
        ]);

        return redirect()->route('presensi.mhs')
            ->with('success', 'Presensi berhasil disimpan');
    }

    // rekap permahasiswa
    public function presensiMahasiswaRekap()
    {
        $title = "Rekap Presensi Mahasiswa";
        $presensi = Presensi_akademik::with(['matakuliah', 'dosen'])
            ->where('nim', auth()->user()->mahasiswa->nim)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view(
            'mahasiswa.presensi_rekap',
            compact('title', 'presensi')
        );
    }


    public function adminIndex(Request $request)
    {
        $title = "Rekap Presensi (Admin)";

        $presensi = Presensi_akademik::with(['mahasiswa', 'matakuliah', 'dosen'])
            ->orderBy('tanggal', 'desc')
            ->get();

        if ($request->has('cari') && $request->cari) {
            $presensi = $presensi->filter(function ($item) use ($request) {
                return stripos($item->mahasiswa->nim, $request->cari) !== false ||
                    stripos($item->matakuliah->nama_mk, $request->cari) !== false;
            });
        }

        return view(
            'admin.presensi.index',
            compact('title', 'presensi')
        );
    }

    public function adminDetail($nim)
    {
        $title = "Detail Presensi Mahasiswa";

        $presensi = Presensi_akademik::with(['matakuliah', 'dosen'])
            ->where('nim', $nim)
            ->orderBy('tanggal', 'desc')
            ->get();

        $mahasiswa = $presensi->first()?->mahasiswa;

        return view(
            'admin.presensi.detail',
            compact('title', 'presensi', 'mahasiswa')
        );
    }
    public function destroy($id)
    {
        Presensi_akademik::findOrFail($id)->delete();

        return back()->with('success', 'Presensi berhasil dihapus');
    }

    public function adminCreate()
    {
        $title = "Tambah Presensi";

        $jadwal = Jadwal_akademik::with(['matakuliah', 'dosen', 'golongan'])
            ->get();

        return view(
            'admin.presensi.create',
            compact('title', 'jadwal')
        );
    }
    public function adminStore(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required',
            'tanggal' => 'required'
        ]);

        $jadwal = Jadwal_akademik::findOrFail($request->jadwal_id);

        $mahasiswaList = $request->mahasiswa;

        foreach ($mahasiswaList as $nim => $data) {

            // Cegah double presensi
            $cek = Presensi_akademik::where('nim', $nim)
                ->where('kode_mk', $jadwal->kode_mk)
                ->where('tanggal', $request->tanggal)
                ->exists();

            if ($cek) {
                continue; // skip jika sudah ada
            }

            Presensi_akademik::create([
                'hari' => $jadwal->hari,
                'tanggal' => $request->tanggal,
                'nim' => $nim,
                'kode_mk' => $jadwal->kode_mk,
                'nip' => auth()->user()->dosen->nip,
                'status' => $data['status'],
                'keterangan' => $data['keterangan'] ?? null,
                'bukti' => null
            ]);
        }

        return redirect()->route('admin.presensi.index')
            ->with('success', 'Presensi berhasil disimpan');
    }


    public function adminEdit($id)
    {
        $title = "Edit Presensi";

        $presensi = Presensi_akademik::findOrFail($id);
        $mahasiswa = Mahasiswa::all();
        $matakuliah = Matakuliah::all();
        $dosen = Dosen::all();

        return view(
            'admin.presensi.edit',
            compact('title', 'presensi', 'mahasiswa', 'matakuliah', 'dosen')
        );
    }
    public function adminUpdate(Request $request, $id)
    {
        $presensi = Presensi_akademik::findOrFail($id);

        $presensi->update([
            'tanggal' => $request->tanggal,
            'nim' => $request->nim,
            'kode_mk' => $request->kode_mk,
            'nip' => $request->nip,
            'status' => $request->status
        ]);

        return redirect()->route('admin.presensi.index')
            ->with('success', 'Presensi berhasil diupdate');
    }
}
