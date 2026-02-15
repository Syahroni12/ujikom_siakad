<?php

namespace App\Http\Controllers;

use App\Models\Pengampu;
use App\Models\Dosen;
use App\Models\Matakuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert as FacadesAlert;

class PengampuController extends Controller
{
    public function index(Request $request)
    {
        $title = "Data Pengampu";
        $query = Pengampu::with(['dosen', 'matakuliah']);

        if ($request->has('search') && $request->search != '') {

            $query->whereHas('dosen', function ($q) use ($request) {
                $q->where('nama_dosen', 'like', '%' . $request->search . '%')
                    ->orWhere('nip', 'like', '%' . $request->search . '%');
            })
                ->orWhereHas('matakuliah', function ($q) use ($request) {
                    $q->where('nama_mk', 'like', '%' . $request->search . '%')
                        ->orWhere('kode_mk', 'like', '%' . $request->search . '%');
                });
        }

        $pengampu = $query->paginate(30);

        return view('pengampu.index', compact('pengampu', 'title'));
    }

    public function create()
    {
        $title = "Tambah Pengampu";
        $dosen = Dosen::all();
        $matakuliah = Matakuliah::all();

        return view('pengampu.create', compact('title', 'dosen', 'matakuliah'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nip'       => 'required|exists:dosen,nip',
            'kode_mk'   => 'required|array|min:1',
            'kode_mk.*' => 'exists:matakuliah,kode_mk',
        ]);

        if ($validator->fails()) {
            FacadesAlert::error('Gagal', $validator->errors()->first());
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {

            FacadesDB::beginTransaction();

            foreach ($request->kode_mk as $mk) {

                Pengampu::firstOrCreate([
                    'nip'     => $request->nip,
                    'kode_mk' => $mk
                ]);
            }

            FacadesDB::commit();

            FacadesAlert::success('Berhasil', 'Data pengampu berhasil ditambahkan');
            return redirect()->route('pengampu.index');
        } catch (\Exception $e) {

            FacadesDB::rollBack();
            FacadesAlert::error('Gagal', $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function show($id)
    {
        $title = "Detail Pengampu";
        $pengampu = Pengampu::with(['dosen', 'matakuliah'])->findOrFail($id);

        return view('pengampu.show', compact('pengampu', 'title'));
    }

    public function edit($id)
    {
        $title = "Edit Pengampu";
        $pengampu = Pengampu::findOrFail($id);
        $dosen = Dosen::all();
        $matakuliah = Matakuliah::all();

        return view('pengampu.edit', compact(
            'title',
            'pengampu',
            'dosen',
            'matakuliah'
        ));
    }

    public function update(Request $request, $id)
    {
        $pengampu = Pengampu::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nip'     => 'required|exists:dosen,nip',
            'kode_mk' => 'required|exists:matakuliah,kode_mk',
        ]);

        if ($validator->fails()) {
            FacadesAlert::error('Gagal', $validator->errors()->first());
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {

            FacadesDB::beginTransaction();

            // 🔒 cek apakah kombinasi nip + kode_mk sudah ada (selain data yg sedang diedit)
            $exists = Pengampu::where('nip', $request->nip)
                ->where('kode_mk', $request->kode_mk)
                ->where('id', '!=', $pengampu->id)
                ->exists();

            if ($exists) {
                FacadesDB::rollBack();
                FacadesAlert::error('Gagal', 'Data pengampu dengan dosen dan mata kuliah tersebut sudah ada.');
                return redirect()->back()->withInput();
            }

            $pengampu->update([
                'nip'     => $request->nip,
                'kode_mk' => $request->kode_mk,
            ]);

            FacadesDB::commit();

            FacadesAlert::success('Berhasil', 'Data pengampu berhasil diperbarui');
            return redirect()->route('pengampu.index');
        } catch (\Exception $e) {

            FacadesDB::rollBack();
            FacadesAlert::error('Gagal', $e->getMessage());
            return redirect()->back()->withInput();
        }
    }


    public function destroy($id)
    {
        try {

            $pengampu = Pengampu::findOrFail($id);
            $pengampu->delete();

            FacadesAlert::success('Berhasil', 'Data pengampu berhasil dihapus');
            return redirect()->back();
        } catch (\Exception $e) {

            FacadesAlert::error('Gagal', $e->getMessage());
            return redirect()->back();
        }
    }
}
