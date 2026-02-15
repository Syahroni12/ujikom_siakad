@extends('master')
@section('main')
    <div class="container py-4">

        <h4 class="fw-bold mb-3">
            KRS - {{ $mahasiswa->nama }}
        </h4>
        <a href="{{ route('krs.index') }}" class="btn btn-danger">kembali</a>
        <p class="text-muted">
            Total SKS: <strong>{{ $totalSks }}</strong>
        </p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row">

            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <h6 class="fw-bold">Tambah Mata Kuliah</h6>

                        <form action="{{ route('admin.krs.store', $mahasiswa->nim) }}" method="POST">
                            @csrf

                            <select name="kode_mk" class="form-control mb-3">
                                @foreach ($matakuliah as $mk)
                                    <option value="{{ $mk->kode_mk }}">
                                        {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)
                                    </option>
                                @endforeach
                            </select>

                            <button class="btn btn-success rounded-pill">
                                Tambah
                            </button>

                        </form>

                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <h6 class="fw-bold">Daftar KRS</h6>

                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Matkul</th>
                                    <th>SKS</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($krs as $item)
                                    <tr>
                                        <td>{{ $item->matakuliah->nama_mk }}</td>
                                        <td>{{ $item->matakuliah->sks }}</td>
                                        <td>
                                            <form action="{{ route('admin.krs.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm rounded-pill">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
