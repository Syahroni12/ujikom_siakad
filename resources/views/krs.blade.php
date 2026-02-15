@extends('master')

@section('main')
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h4 class="fw-bold">{{ $title }}</h4>
                <p class="text-muted small mb-0">
                    Daftar Mahasiswa
                </p>
            </div>

            {{-- Form Search --}}
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control rounded-pill" placeholder="Cari nama / NIM..."
                    value="{{ request('search') }}">

                <button class="btn btn-outline-primary rounded-pill px-4">
                    Cari
                </button>
            </form>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light text-center">
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Semester</th>
                                <th>Golongan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @forelse($mahasiswa as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nim }}</td>
                                    <td>{{ $item->Nama }}</td>
                                    <td>{{ $item->Semester }}</td>
                                    <td>{{ $item->golongan->nama_gol ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('admin.krs.show', $item->nim) }}"
                                            class="btn btn-primary btn-sm rounded-pill">
                                            Kelola KRS
                                        </a>
                                        <a href="{{ route('admin.krs.detail', $item->nim) }}"
                                            class="btn btn-info btn-sm rounded-pill">
                                            Detail KRS
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-muted">
                                        Data mahasiswa tidak ditemukan
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-3">
                        {{ $mahasiswa->links() }}
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection
