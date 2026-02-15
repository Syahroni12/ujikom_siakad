@extends('master')

@section('main')
    <div class="container py-4">

        <h4 class="fw-bold mb-4">Tambah Matakuliah</h4>

        <form action="{{ route('matakuliah.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Kode MK</label>
                <input type="text" name="kode_mk" class="form-control">
            </div>

            <div class="mb-3">
                <label>Nama MK</label>
                <input type="text" name="nama_mk" class="form-control">
            </div>

            <div class="mb-3">
                <label>SKS</label>
                <input type="number" name="sks" class="form-control">
            </div>

            <div class="mb-3">
                <label>Semester</label>
                <input type="number" name="semester" class="form-control">
            </div>

            <button class="btn btn-primary rounded-pill px-4">Simpan</button>
            <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary rounded-pill">Kembali</a>

        </form>
    </div>
@endsection
