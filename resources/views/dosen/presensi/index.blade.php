@extends('master')
@section('main')
    <div class="container py-4">
        <h4 class="fw-bold mb-4">{{ $title }}</h4>

        <a href="{{ route('presensi.pilih') }}" class="btn btn-primary rounded-pill mb-3">
            + Input Presensi
        </a>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Matkul</th>
                    <th>Mahasiswa</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($presensi as $p)
                    <tr>
                        <td>{{ $p->tanggal }}</td>
                        <td>{{ $p->matakuliah->nama_mk }}</td>
                        <td>{{ $p->mahasiswa->Nama }}</td>
                        <td>{{ $p->status }}</td>
                        <td>
                            <a href="{{ route('presensi.edit', $p->id) }}" class="btn btn-warning btn-sm rounded-pill">
                                Edit
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
@endsection
