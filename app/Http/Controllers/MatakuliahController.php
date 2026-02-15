<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\Facades\Alert;

class MatakuliahController extends Controller
{
    // ================= INDEX =================
    public function index(Request $request)
    {
        $title = "Data Matakuliah";
        $query = Matakuliah::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('kode_mk', 'like', '%' . $request->search . '%')
                ->orWhere('nama_mk', 'like', '%' . $request->search . '%')
                ->orWhere('sks', 'like', '%' . $request->search . '%')
                ->orWhere('semester', 'like', '%' . $request->search . '%');
        }

        $matakuliah = $query->paginate(30);

        return view('matakuliah.index', compact('matakuliah', 'title'));
    }

    // ================= CREATE =================
    public function create()
    {
        $title = "Tambah Matakuliah";
        return view('matakuliah.create', compact('title'));
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_mk' => 'required|unique:matakuliah,kode_mk',
            'nama_mk' => 'required',
            'sks' => 'required|numeric',
            'semester' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal', $validator->errors()->first());
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            Matakuliah::create([
                'kode_mk' => $request->kode_mk,
                'nama_mk' => $request->nama_mk,
                'sks' => $request->sks,
                'semester' => $request->semester,
            ]);

            DB::commit();

            Alert::success('Berhasil', 'Data matakuliah berhasil ditambahkan');
            return redirect()->route('matakuliah.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Gagal', $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    // ================= SHOW =================
    public function show($kode_mk)
    {
        $title = "Detail Matakuliah";
        $matakuliah = Matakuliah::findOrFail($kode_mk);

        return view('matakuliah.show', compact('matakuliah', 'title'));
    }

    // ================= EDIT =================
    public function edit($kode_mk)
    {
        $title = "Edit Matakuliah";
        $matakuliah = Matakuliah::findOrFail($kode_mk);

        return view('matakuliah.edit', compact('matakuliah', 'title'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $kode_mk)
    {
        $matakuliah = Matakuliah::findOrFail($kode_mk);

        $validator = Validator::make($request->all(), [
            'kode_mk' => [
                'required',
                Rule::unique('matakuliah', 'kode_mk')->ignore($kode_mk, 'kode_mk')
            ],
            'nama_mk' => 'required',
            'sks' => 'required|numeric',
            'semester' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal', $validator->errors()->first());
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $matakuliah->update([
                'kode_mk' => $request->kode_mk,
                'nama_mk' => $request->nama_mk,
                'sks' => $request->sks,
                'semester' => $request->semester,
            ]);

            DB::commit();

            Alert::success('Berhasil', 'Data matakuliah berhasil diperbarui');
            return redirect()->route('matakuliah.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Gagal', $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    // ================= DESTROY =================
    public function destroy($kode_mk)
    {
        $matakuliah = Matakuliah::findOrFail($kode_mk);
        $matakuliah->delete();

        Alert::success('Berhasil', 'Data matakuliah berhasil dihapus');
        return redirect()->back();
    }
}
