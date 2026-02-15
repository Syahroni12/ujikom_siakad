@extends('master')

@section('main')
    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h4 class="fw-bold mb-1">Data Matakuliah</h4>
                <p class="text-muted small mb-0">Daftar matakuliah terdaftar</p>
            </div>

            <div class="text-end">

                <a href="{{ route('matakuliah.create') }}" class="btn btn-primary rounded-pill px-4 mb-3">
                    + Tambah Matakuliah
                </a>

                <form action="{{ route('matakuliah.index') }}" method="GET" class="d-flex gap-2 justify-content-end">

                    <input type="text" name="search" class="form-control rounded-pill" style="width: 250px;"
                        placeholder="Cari Kode / Nama MK..." value="{{ request('search') }}">

                    <button class="btn btn-outline-primary rounded-pill px-4">
                        Cari
                    </button>

                    <a href="{{ route('matakuliah.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Refresh
                    </a>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover text-center mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama MK</th>
                            <th>SKS</th>
                            <th>Semester</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($matakuliah as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->kode_mk }}</td>
                                <td>{{ $item->nama_mk }}</td>
                                <td>{{ $item->sks }}</td>
                                <td>{{ $item->semester }}</td>
                                <td>
                                    <a href="{{ route('matakuliah.edit', $item->kode_mk) }}"
                                        class="btn btn-warning btn-sm rounded-pill">Edit</a>

                                    <a href="{{ route('matakuliah.show', $item->kode_mk) }}"
                                        class="btn btn-info btn-sm rounded-pill">Detail</a>

                                    <form action="{{ route('matakuliah.destroy', $item->kode_mk) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm rounded-pill">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">Data belum tersedia</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
