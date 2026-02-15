@extends('master')

@section('main')
    <div class="container-fluid py-4">

        {{-- Header --}}
        <div class="mb-4">
            <h4 class="fw-bold mb-1">Dashboard Admin</h4>
            <p class="text-muted small mb-0">
                Selamat datang, {{ auth()->user()->name ?? 'Admin' }} 👋
            </p>
        </div>

        {{-- Statistik Cards --}}
        <div class="row g-4 mb-4">

            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h6 class="text-muted">Total Dosen</h6>
                        <h3 class="fw-bold">{{ $totalDosen ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h6 class="text-muted">Total Mahasiswa</h6>
                        <h3 class="fw-bold">{{ $totalMahasiswa ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h6 class="text-muted">Total Mata Kuliah</h6>
                        <h3 class="fw-bold">{{ $totalMatkul ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h6 class="text-muted">Total Jadwal</h6>
                        <h3 class="fw-bold">{{ $totalJadwal ?? 0 }}</h3>
                    </div>
                </div>
            </div>

        </div>

        {{-- Shortcut Menu --}}
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Menu Cepat</h6>

                <div class="d-flex flex-wrap gap-3">

                    <a href="{{ route('dosen.index') }}" class="btn btn-outline-primary rounded-pill px-4">
                        Data Dosen
                    </a>

                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-success rounded-pill px-4">
                        Data Mahasiswa
                    </a>

                    <a href="{{ route('matakuliah.index') }}" class="btn btn-outline-warning rounded-pill px-4">
                        Mata Kuliah
                    </a>

                    <a href="{{ route('jadwal.index') }}" class="btn btn-outline-dark rounded-pill px-4">
                        Jadwal Akademik
                    </a>

                </div>
            </div>
        </div>



    </div>
@endsection
