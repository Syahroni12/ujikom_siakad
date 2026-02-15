@extends('master')

@section('main')
    <div class="container-fluid py-4">

        <div class="mb-4">
            <h4 class="fw-bold mb-1">Detail Jadwal Kuliah</h4>
            <p class="text-muted small mb-0">Informasi jadwal perkuliahan</p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <table class="table table-borderless">
                    <tr>
                        <th width="200">Hari</th>
                        <td>{{ $jadwal->hari }}</td>
                    </tr>
                    <tr>
                        <th>Jam</th>
                        <td>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                    </tr>
                    <tr>
                        <th>Mata Kuliah</th>
                        <td>{{ $jadwal->matakuliah->nama_mk ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Ruang</th>
                        <td>{{ $jadwal->ruangan->nama_ruang ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Golongan</th>
                        <td>{{ $jadwal->golongan->nama_gol ?? '-' }}</td>
                    </tr>
                </table>

                <div class="text-end">
                    <a href="{{ route('jadwal.index') }}" class="btn btn-secondary rounded-pill px-4">
                        Kembali
                    </a>
                    <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="btn btn-warning rounded-pill px-4">
                        Edit
                    </a>
                </div>

            </div>
        </div>

    </div>
@endsection
