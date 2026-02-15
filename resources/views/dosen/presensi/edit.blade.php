@extends('master')

@section('main')
    <div class="container py-4">

        <div class="mb-4">
            <h4 class="fw-bold">{{ $title }}</h4>
            <p class="text-muted small">
                Edit status kehadiran mahasiswa
            </p>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">

                <form action="{{ route('presensi.update', $presensi->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nim</label>
                            <input type="text" class="form-control" value="{{ $presensi->mahasiswa->nim }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Mahasiswa</label>
                            <input type="text" class="form-control" value="{{ $presensi->mahasiswa->Nama }}" readonly>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Tanggal</label>
                            <input type="text" class="form-control" value="{{ $presensi->tanggal }}" readonly>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Mata Kuliah</label>
                            <input type="text" class="form-control" value="{{ $presensi->matakuliah->nama_mk }}"
                                readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status Kehadiran</label>
                        <select name="status" class="form-control">
                            <option value="Hadir" {{ $presensi->status == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="Sakit" {{ $presensi->status == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="Izin" {{ $presensi->status == 'Izin' ? 'selected' : '' }}>Izin</option>
                            <option value="Alpa" {{ $presensi->status == 'Alpa' ? 'selected' : '' }}>Alpa</option>
                        </select>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('presensi.index') }}" class="btn btn-secondary rounded-pill px-4">
                            Batal
                        </a>

                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            Update
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
@endsection
