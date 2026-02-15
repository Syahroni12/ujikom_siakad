<?php

namespace App\Http\Controllers;

use App\Models\Golongan;
use App\Models\Jadwal_akademik;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Container\Attributes\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\Facades\Alert as FacadesAlert;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $title = "Data Mahasiswa";
        $query = Mahasiswa::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('Nama', 'like', '%' . $request->search . '%')
                ->orWhere('nim', 'like', '%' . $request->search . '%')
                ->orWhereHas('golongan', function ($q) use ($request) {
                    $q->where('nama_gol', 'like', '%' . $request->search . '%');
                })
                //   Alamat
                ->orWhere('Alamat', 'like', '%' . $request->search . '%');;
        }

        $mahasiswa = $query->paginate(30);
        return view('mahasiswa.index', compact('mahasiswa', 'title'));
    }
    // create, store, show, edit, update, destroy methods can be added here as needed
    public function create()
    {
        $title = "Tambah Mahasiswa";
        $golongan = Golongan::all();
        return view('mahasiswa.create', compact('title', 'golongan'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nim' => 'required|unique:mahasiswa,nim',
            'Nama' => 'required',
            'id_gol' => 'required|exists:golongan,id_gol',
            'Alamat' => 'required',
            'NoHp' => 'required|numeric',
            'email' => 'nullable|email|unique:users,email',
        ]);
        if ($validator->fails()) {
            FacadesAlert::error('Gagal', $validator->errors()->first());
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            FacadesDB::beginTransaction();
            $existingUser = User::where('email', $request->email)->first();
            if ($existingUser) {
                throw new \Exception('Email sudah terdaftar. Silahkan gunakan email lain.');
            }

            $user = User::create([
                'name' => $request->Nama,
                'email' => $request->email ?? $request->nim . '@example.com',
                'password' => bcrypt($request->nim), // default password
                'role' => 'mahasiswa',
            ]);


            Mahasiswa::create([
                'nim' => $request->nim,
                'Nama' => $request->Nama,
                'NoHp' => $request->NoHp,
                'Semester' => $request->Semester,
                'id_gol' => $request->id_gol,
                'Alamat' => $request->Alamat,
                'user_id' => $user->id,
            ]);

            FacadesDB::commit();

            FacadesAlert::success('Berhasil', 'Data mahasiswa berhasil ditambahkan');
            return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan');
        } catch (\Exception $e) {
            FacadesAlert::error('Gagal', $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function update(Request $request, $nim)
    {

        $mahasiswa = Mahasiswa::with('user')->findOrFail($nim);
        $validator = Validator::make($request->all(), [
            'nim' => [
                'required',
                Rule::unique('mahasiswa', 'nim')->ignore($nim, 'nim')
            ],
            'Nama' => 'required',
            'id_gol' => 'required|exists:golongan,id_gol',
            'Alamat' => 'required',
            'NoHp' => 'required|numeric',
            'Semester' => 'required',
            'email' => [
                'nullable',
                'email',
                Rule::unique('users', 'email')->ignore($mahasiswa->user->id ?? null)
            ],
        ]);

        if ($validator->fails()) {
            FacadesAlert::error('Gagal', $validator->errors()->first());
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            FacadesDB::beginTransaction();
            $mahasiswa = Mahasiswa::findOrFail($nim);

            $mahasiswa->update([
                'nim' => $request->nim,
                'Nama' => $request->Nama,
                'NoHp' => $request->NoHp,
                'Semester' => $request->Semester,
                'id_gol' => $request->id_gol,
                'Alamat' => $request->Alamat,
            ]);

            if ($request->email) {
                $mahasiswa->user->update([
                    'name' => $request->Nama,
                    "password" => bcrypt($request->nim),
                    'email' => $request->email,
                ]);
            }

            FacadesDB::commit();

            FacadesAlert::success('Berhasil', 'Data mahasiswa berhasil diperbarui');
            return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui');
        } catch (\Exception $e) {
            FacadesAlert::error('Gagal', $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    // edit
    public function edit($nim)
    {
        $title = "Edit Mahasiswa";
        $mahasiswa = Mahasiswa::with(['golongan', 'user'])->findOrFail($nim);
        $golongan = Golongan::all();
        return view('mahasiswa.edit', compact('title', 'mahasiswa', 'golongan'));
    }

    // destroy
    public function destroy($nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);
        $id_user = User::where('id', $mahasiswa->user_id)->first();
        $mahasiswa->delete();
        if ($id_user) {
            $id_user->delete();
        }
        FacadesAlert::success('Berhasil', 'Data mahasiswa berhasil dihapus');

        return redirect()->back();
    }



    public function jadwal_mhs()
    {
        $title = "Jadwal Kuliah Saya";

        // $title = "Jadwal Mengajar Saya";



        $kodeMatkul = Krs::where('nim', auth()->user()->mahasiswa->nim)
            ->pluck('kode_mk');

        $jadwal = Jadwal_akademik::with(['matakuliah', 'ruangan', 'golongan'])
            ->whereIn('kode_mk', $kodeMatkul)
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('hari');

        return view('mahasiswa.jadwal_permhs', compact('title', 'jadwal'));

        // return view('mahasiswa.jadwal', compact('title', 'jadwal'));
    }
}
