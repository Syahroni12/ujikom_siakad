@extends('master')

@section('main')
    <div class="container py-4">

        <div class="mb-4">
            <h4 class="fw-bold">{{ $title }}</h4>
            <p class="text-muted small mb-0">
                NIM : <strong>{{ $mahasiswa->nim }}</strong><br>
                Nama : <strong>{{ $mahasiswa->nama }}</strong>
            </p>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">

                <div class="mb-3">
                    <span class="text-muted">
                        Total SKS :
                    </span>
                    <strong>{{ $totalSks }} SKS</strong>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light text-center">
                            <tr>
                                <th>No</th>
                                <th>Kode MK</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @forelse($krs as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->kode_mk }}</td>
                                    <td>{{ $item->matakuliah->nama_mk }}</td>
                                    <td>{{ $item->matakuliah->sks }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-muted">
                                        Mahasiswa belum mengambil mata kuliah
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-3">
                    <a href="{{ route('krs.index') }}" class="btn btn-secondary rounded-pill px-4">
                        Kembali
                    </a>
                </div>

            </div>
        </div>

    </div>
@endsection
