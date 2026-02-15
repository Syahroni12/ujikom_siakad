@extends('master')

@section('main')

    {{-- lihat rekap --}}
    <div class="container py-4">
        {{-- <h4 class="fw-bold mb-4">Rekap Presensi</h4> --}}
        <a href="{{ route('presensi.mhs.rekap') }}" class="btn btn-primary rounded-pill mb-3">
            Lihat Rekap Presensi
        </a>
    </div>
    <div class="container py-4">

        <h4 class="fw-bold mb-4">Presensi Hari Ini</h4>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body">

                @if ($jadwal->count() > 0)
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Mata Kuliah</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jadwal as $item)
                                <tr>
                                    <td>{{ $item->matakuliah->nama_mk }}</td>
                                    <td>

                                        <form action="{{ route('presensi.mhs.store', $item->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button class="btn btn-success btn-sm rounded-pill">
                                                Presensi
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center text-muted py-4">
                        Tidak ada jadwal hari ini
                    </div>
                @endif

            </div>
        </div>

    </div>
@endsection
