@extends('master')

@section('main')
    <div class="container py-4">

        <h4 class="fw-bold mb-4">Detail Matakuliah</h4>

        <ul class="list-group">
            <li class="list-group-item"><strong>Kode:</strong> {{ $matakuliah->kode_mk }}</li>
            <li class="list-group-item"><strong>Nama:</strong> {{ $matakuliah->nama_mk }}</li>
            <li class="list-group-item"><strong>SKS:</strong> {{ $matakuliah->sks }}</li>
            <li class="list-group-item"><strong>Semester:</strong> {{ $matakuliah->semester }}</li>
        </ul>

        <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary mt-3 rounded-pill">Kembali</a>

    </div>
@endsection
