<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jadwal_akademik;
use App\Models\Matakuliah;
use App\Models\Pengampu;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\Facades\Alert;

class DosenController extends Controller
{
    public function index(Request $request)
    {
        $title = "Data Dosen";
        $query = Dosen::with('user');

        if ($request->has('search') && $request->search != '') {
            $query->where('nama_dosen', 'like', '%' . $request->search . '%')
                ->orWhere('nip', 'like', '%' . $request->search . '%')
                ->orWhere('no_telp', 'like', '%' . $request->search . '%')
                ->orWhere('alamat', 'like', '%' . $request->search . '%');
        }

        $dosen = $query->paginate(30);
        return view('dosen.index', compact('dosen', 'title'));
    }

    // ================= CREATE =================
    public function create()
    {
        $title = "Tambah Dosen";
        return view('dosen.create', compact('title'));
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nip' => 'required|unique:dosen,nip',
            'nama_dosen' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required|numeric',
            'email' => 'required|email|unique:users,email',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal', $validator->errors()->first());
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $user = User::create([
                'name' => $request->nama_dosen,
                'email' => $request->email,
                'password' => bcrypt($request->nip),
                'role' => 'dosen',
            ]);

            Dosen::create([
                'nip' => $request->nip,
                'nama_dosen' => $request->nama_dosen,
                'alamat' => $request->alamat,
                'no_telp' => $request->no_telp,
                'user_id' => $user->id,
            ]);

            DB::commit();

            Alert::success('Berhasil', 'Data dosen berhasil ditambahkan');
            return redirect()->route('dosen.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Gagal', $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    // ================= SHOW =================
    public function show($nip)
    {
        $title = "Detail Dosen";
        $dosen = Dosen::with('user')->findOrFail($nip);
        return view('dosen.show', compact('dosen', 'title'));
    }

    // ================= EDIT =================
    public function edit($nip)
    {
        $title = "Edit Dosen";
        $dosen = Dosen::with('user')->findOrFail($nip);
        return view('dosen.edit', compact('dosen', 'title'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $nip)
    {
        $dosen = Dosen::with('user')->findOrFail($nip);

        $validator = Validator::make($request->all(), [
            'nip' => [
                'required',
                Rule::unique('dosen', 'nip')->ignore($nip, 'nip')
            ],
            'nama_dosen' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required|numeric',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($dosen->user->id ?? null)
            ],
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal', $validator->errors()->first());
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $dosen->update([
                'nip' => $request->nip,
                'nama_dosen' => $request->nama_dosen,
                'alamat' => $request->alamat,
                'no_telp' => $request->no_telp,
            ]);

            $dosen->user->update([
                'name' => $request->nama_dosen,
                'email' => $request->email,
                'password' => bcrypt($request->nip), // reset password sesuai NIP
            ]);

            DB::commit();

            Alert::success('Berhasil', 'Data dosen berhasil diperbarui');
            return redirect()->route('dosen.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Gagal', $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    // ================= DESTROY =================
    public function destroy($nip)
    {
        $dosen = Dosen::findOrFail($nip);
        $dosen->delete(); // user otomatis kehapus karena cascade

        Alert::success('Berhasil', 'Data dosen berhasil dihapus');
        return redirect()->back();
    }


    // jadwal perdosen
    public function jadwal_dosen(Request $request)
    {
        $title = "Jadwal Mengajar Saya";



        $kodeMatkul = Pengampu::where('nip', auth()->user()->dosen->nip)
            ->pluck('kode_mk');

        $jadwal = Jadwal_akademik::with(['matakuliah', 'ruangan', 'golongan'])
            ->whereIn('kode_mk', $kodeMatkul)
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('hari');

        return view('dosen.jadwal_perdosen', compact('title', 'jadwal'));
    }



    public function matakuliah_dosen()
    {
        $title = "Mata Kuliah yang Diampu";

        // Ambil nip dosen yang login
        // $nip = $request->user()->nip;

        // Ambil semua kode_mk yang dia ampu
        $kodeMatkul = Pengampu::where('nip', auth()->user()->dosen->nip)
            ->pluck('kode_mk');

        // Ambil detail mata kuliah
        $matakuliah = Matakuliah::whereIn('kode_mk', $kodeMatkul)
            ->get();

        return view('dosen.matakuliah_diampu', compact('title', 'matakuliah'));
    }
}
