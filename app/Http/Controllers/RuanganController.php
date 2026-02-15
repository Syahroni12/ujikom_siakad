<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class RuanganController extends Controller
{
    // Get ruangan data
    public function getruangan()
    {
        $ruangan = Ruangan::paginate(30);
        $title = "Data Ruangan";
        return view('ruanga', compact('ruangan', 'title'));
    }

    // Tambah ruangan
    public function tambahruangan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_ruang' => 'required',
        ]);
        if ($validator->fails()) {
            Alert::error('Gagal', 'Silahkan isi semua field yang wajib diisi');
            'Nama ruang wajib diisi. ';
            return redirect()->back()->withErrors($validator)->withInput();
        }
        Ruangan::create([
            'nama_ruang' => $request->nama_ruang,
        ]);
        Alert::success('Berhasil', 'Data ruangan berhasil ditambahkan');
        return redirect()->back();
    }

    // Update ruangan
    public function updateruangan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_ruang' => 'required',
        ]);
        if ($validator->fails()) {
            Alert::error('Gagal', 'Silahkan isi semua field yang wajib diisi');
            'Nama ruang wajib diisi. ';
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $ruangan = Ruangan::find($request->id_ruang);
        $ruangan->update([
            'nama_ruang' => $request->nama_ruang,
        ]);
        Alert::success('Berhasil', 'Data ruangan berhasil diupdate');
        return redirect()->back();
    }

    // Delete ruangan
    public function deleteruangan($id_ruang)
    {
        $ruangan = Ruangan::find($id_ruang);
        $ruangan->delete();
        Alert::success('Berhasil', 'Data ruangan berhasil dihapus');
        return redirect()->back();
    }
}
