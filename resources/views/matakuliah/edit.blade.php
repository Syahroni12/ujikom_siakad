@extends('master')

@section('main')
    <div class="container py-4">

        <h4 class="fw-bold mb-4">Edit Matakuliah</h4>

        <form action="{{ route('matakuliah.update', $matakuliah->kode_mk) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kode MK</label>
                <input type="text" name="kode_mk" value="{{ $matakuliah->kode_mk }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>Nama MK</label>
                <input type="text" name="nama_mk" value="{{ $matakuliah->nama_mk }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>SKS</label>
                <input type="number" name="sks" value="{{ $matakuliah->sks }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>Semester</label>
                <input type="number" name="semester" value="{{ $matakuliah->semester }}" class="form-control">
            </div>

            <button class="btn btn-warning rounded-pill px-4">Update</button>
            <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary rounded-pill">Kembali</a>

        </form>
    </div>
@endsection
