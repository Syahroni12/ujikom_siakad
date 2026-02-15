@extends('master')

@section('main')
    <div class="container-fluid py-4">

        {{-- Header --}}
        <div class="mb-4">
            <h4 class="fw-bold">Dashboard Dosen</h4>
            <p class="text-muted small">
                Selamat datang, {{ auth()->user()->name }}
            </p>
        </div>

        {{-- Statistik --}}
        <div class="row g-4 mb-4">

            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h6 class="text-muted">Total Mata Kuliah Diampu</h6>
                        <h3 class="fw-bold">{{ $totalMatkul }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h6 class="text-muted">Total Jadwal Mengajar</h6>
                        <h3 class="fw-bold">{{ $totalJadwal }}</h3>
                    </div>
                </div>
            </div>

        </div>

        {{-- Menu Cepat --}}
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Menu Cepat</h6>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('jadwal_dosen') }}" class="btn btn-outline-primary rounded-pill px-4">
                        Jadwal Mengajar
                    </a>

                    {{-- <a href="{{ route('dosen.matkul') }}" class="btn btn-outline-success rounded-pill px-4">
                        Mata Kuliah Diampu
                    </a> --}}
                </div>
            </div>
        </div>

        {{-- Jadwal Hari Ini --}}
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    Jadwal Hari Ini ({{ $hariIni }})
                </h6>

                @if ($jadwalHariIni->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light text-center">
                                <tr>
                                    <th>Jam</th>
                                    <th>Mata Kuliah</th>
                                    <th>Ruangan</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                @foreach ($jadwalHariIni as $item)
                                    <tr>
                                        <td>
                                            {{ $item->jam_mulai }} -
                                            {{ $item->jam_selesai }}
                                        </td>
                                        <td>{{ $item->matakuliah->nama_mk }}</td>
                                        <td>{{ $item->ruangan->nama_ruang }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        Tidak ada jadwal mengajar hari ini
                    </div>
                @endif

            </div>
        </div>

    </div>
@endsection
