<?php

namespace App\Http\Controllers;

use App\Models\Golongan;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class GolonganController extends Controller
{
    public function getgolongan()
    {
        $golongan = Golongan::paginate(30);
        $title = "Data Golongan";
        return view('golongan.index', compact('golongan', 'title'));
    }
    public function tambahgolongan(Request $request)
    {

        $validator =  Validator::make($request->all(), [
            // 'id_golongan' => 'required|unique:golongan,id_golongan',
            'nama_gol' => 'required',
            // 'keterangan' => 'required',
        ]);
        if ($validator->fails()) {
            Alert::error('Gagal', 'Periksa kembali inputan anda');
            return redirect()->back()->withErrors($validator)->withInput();
        }
        # code...
        Golongan::create([
            // 'id_golongan' => $request->id_golongan,
            'nama_gol' => $request->nama_gol,
            // 'keterangan' => $request->keterangan,
        ]);
        Alert::success('Berhasil', 'Data golongan berhasil ditambahkan');
        return redirect()->back();
    }
    public function updategolongan(Request $request)
    {
        $validator =  Validator::make($request->all(), [

            'nama_gol' => 'required',
            // 'keterangan' => 'required',
        ]);
        if ($validator->fails()) {
            Alert::error('Gagal', 'Periksa kembali inputan anda');
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $golongan = Golongan::find($request->id_gol);
        $golongan->update([
            // 'id_golongan' => $request->id_golongan,
            'nama_gol' => $request->nama_gol,
            // 'keterangan' => $request->keterangan,
        ]);
        Alert::success('Berhasil', 'Data golongan berhasil diupdate');
        return redirect()->back();
    }
    public function deletegolongan($id_gol)
    {
        $golongan = Golongan::find($id_gol);
        $golongan->delete();
        Alert::success('Berhasil', 'Data golongan berhasil dihapus');
        return redirect()->back();
    }
}
