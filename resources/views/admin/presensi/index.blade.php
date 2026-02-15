@extends('master')

@section('main')
    <div class="container py-4">

        <h4 class="fw-bold mb-4">{{ $title }}</h4>
        {{-- cari --}}
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control rounded-pill" placeholder="Cari nama / NIM..."
                value="{{ request('search') }}">

            <button class="btn btn-outline-primary rounded-pill px-4">
                Cari
            </button>
        </form>
        {{-- refres --}}
        <a href="{{ route('admin.presensi.index') }}" class="btn btn-secondary rounded-pill mb-3">
            Refresh
        </a>

        <a href="{{ route('admin.presensi.create') }}" class="btn btn-primary rounded-pill mb-3">+ Input Presensi</a>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Mahasiswa</th>
                    <th>Matkul</th>
                    <th>Dosen</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($presensi as $p)
                    <tr>
                        <td>{{ $p->tanggal }}</td>
                        <td>{{ $p->mahasiswa->Nama }}</td>
                        <td>{{ $p->matakuliah->nama_mk }}</td>
                        <td>{{ $p->dosen->nama_dosen ?? '-' }}</td>
                        <td>{{ $p->status }}</td>
                        <td>
                            <a href="{{ route('admin.presensi.detail', $p->nim) }}"
                                class="btn btn-primary btn-sm rounded-pill">
                                Detail
                            </a>
                            <a href="{{ route('admin.presensi.edit', $p->id) }}"
                                class="btn btn-warning btn-sm rounded-pill">
                                Edit
                            </a>
                            <form action="{{ route('admin.presensi.destroy', $p->id) }}" method="POST" class="d-inline">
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
@endsection
