@extends('master')

@section('main')
    <div class="container py-4">

        <h4 class="fw-bold mb-3">
            Detail Presensi - {{ $mahasiswa->nama }}
        </h4>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Mata Kuliah</th>
                    <th>Dosen</th>
                    <th>Status</th>
                    <th>Bukti</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($presensi as $p)
                    <tr>
                        <td>{{ $p->tanggal }}</td>
                        <td>{{ $p->matakuliah->nama_mk }}</td>
                        <td>{{ $p->dosen->nama_dosen ?? '-' }}</td>
                        <td>{{ $p->status }}</td>
                        <td>
                            @if ($p->bukti)
                                <a href="{{ asset('storage/' . $p->bukti) }}" target="_blank">
                                    Lihat
                                </a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
@endsection
