<?php

namespace App\Http\Controllers;

use App\Models\Golongan;
use App\Models\Jadwal_akademik;
use App\Models\Matakuliah;
use App\Models\Pengampu;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB as FacadesDB;
use RealRashid\SweetAlert\Facades\Alert as FacadesAlert;

class JadwalkuliahController extends Controller
{
    // ================= INDEX =================
    public function index(Request $request)
    {
        $title = "Jadwal Kuliah";

        $query = Jadwal_akademik::with(['matakuliah', 'ruangan', 'golongan']);

        if ($request->has('search') && $request->search != '') {
            $query->where('hari', 'like', '%' . $request->search . '%')
                ->orWhereHas('matakuliah', function ($q) use ($request) {
                    $q->where('nama_mk', 'like', '%' . $request->search . '%');
                })
                ->orWhereHas('ruangan', function ($q) use ($request) {
                    $q->where('nama_ruang', 'like', '%' . $request->search . '%');
                })
                ->orWhereHas('golongan', function ($q) use ($request) {
                    $q->where('nama_gol', 'like', '%' . $request->search . '%');
                });
        }

        $jadwal = $query->paginate(30);

        return view('jadwal.index', compact('jadwal', 'title'));
    }

    // ================= CREATE =================
    public function create()
    {
        $title = "Tambah Jadwal Kuliah";

        $matakuliah = Matakuliah::all();
        $ruangan    = Ruangan::all();
        $golongan   = Golongan::all();

        // 🔥 Tambahkan ini
        $pengampu   = Pengampu::with('dosen')->get();

        return view('jadwal.create', compact(
            'title',
            'matakuliah',
            'ruangan',
            'golongan',
            'pengampu' // <- penting
        ));
    }


    // ================= STORE =================
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'hari'        => 'required',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kode_mk'     => 'required|exists:matakuliah,kode_mk',
            'id_ruang'    => 'required|exists:ruangan,id_ruang',
            'id_gol'      => 'required|exists:golongan,id_gol',
            'nip'         => 'required|exists:dosen,nip',
        ]);

        if ($validator->fails()) {
            FacadesAlert::error('Gagal', $validator->errors()->first());
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            FacadesDB::beginTransaction();

            Jadwal_akademik::create([
                'hari'        => $request->hari,
                'jam_mulai'   => $request->jam_mulai,
                'jam_selesai' => $request->jam_selesai,
                'kode_mk'     => $request->kode_mk,
                'id_ruang'    => $request->id_ruang,
                'id_gol'      => $request->id_gol,
                'nip'         => $request->nip,
            ]);

            FacadesDB::commit();

            FacadesAlert::success('Berhasil', 'Jadwal berhasil ditambahkan');
            return redirect()->route('jadwal.index');
        } catch (\Exception $e) {
            FacadesDB::rollBack();
            FacadesAlert::error('Gagal', $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    // ================= SHOW =================
    public function show($id)
    {
        $title = "Detail Jadwal Kuliah";

        $jadwal = Jadwal_akademik::with(['matakuliah', 'ruangan', 'golongan'])
            ->findOrFail($id);

        return view('jadwal.show', compact('jadwal', 'title'));
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $title = "Edit Jadwal Kuliah";

        $jadwal = Jadwal_akademik::findOrFail($id);
        $matakuliah = Matakuliah::all();
        $ruangan    = Ruangan::all();
        $golongan   = Golongan::all();
        $matakuliah = Matakuliah::all();


        // 🔥 Tambahkan ini
        $pengampu   = Pengampu::with('dosen')->get();
        return view('jadwal.edit', compact(
            'title',
            'jadwal',
            'matakuliah',
            'ruangan',
            'golongan',
            'pengampu'
        ));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $jadwal = Jadwal_akademik::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'hari'        => 'required',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kode_mk'     => 'required|exists:matakuliah,kode_mk',
            'id_ruang'    => 'required|exists:ruangan,id_ruang',
            'id_gol'      => 'required|exists:golongan,id_gol',
        ]);

        if ($validator->fails()) {
            FacadesAlert::error('Gagal', $validator->errors()->first());
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            FacadesDB::beginTransaction();

            $jadwal->update([
                'hari'        => $request->hari,
                'jam_mulai'   => $request->jam_mulai,
                'jam_selesai' => $request->jam_selesai,
                'kode_mk'     => $request->kode_mk,
                'id_ruang'    => $request->id_ruang,
                'id_gol'      => $request->id_gol,
            ]);

            FacadesDB::commit();

            FacadesAlert::success('Berhasil', 'Jadwal berhasil diperbarui');
            return redirect()->route('jadwal.index');
        } catch (\Exception $e) {
            FacadesDB::rollBack();
            FacadesAlert::error('Gagal', $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    // ================= DESTROY =================
    public function destroy($id)
    {
        $jadwal = Jadwal_akademik::findOrFail($id);
        $jadwal->delete();

        FacadesAlert::success('Berhasil', 'Jadwal berhasil dihapus');
        return redirect()->back();
    }
}
