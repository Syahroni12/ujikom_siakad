@extends('master')

@section('main')
    <div class="container py-4">

        <h4 class="fw-bold mb-4">{{ $title }}</h4>

        @if ($presensi->count() > 0)
            @php
                $grouped = $presensi->groupBy('kode_mk');
            @endphp

            @foreach ($grouped as $kodeMk => $items)
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">

                        <h5 class="fw-bold mb-3">
                            {{ $items->first()->matakuliah->nama_mk }}
                        </h5>

                        {{-- RINGKASAN --}}
                        <div class="row text-center mb-3">

                            <div class="col-md-3">
                                <div class="bg-success text-white rounded p-2">
                                    Hadir <br>
                                    <strong>{{ $items->where('status', 'Hadir')->count() }}</strong>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="bg-warning text-dark rounded p-2">
                                    Izin <br>
                                    <strong>{{ $items->where('status', 'Izin')->count() }}</strong>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="bg-info text-white rounded p-2">
                                    Sakit <br>
                                    <strong>{{ $items->where('status', 'Sakit')->count() }}</strong>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="bg-danger text-white rounded p-2">
                                    Alpa <br>
                                    <strong>{{ $items->where('status', 'Alpa')->count() }}</strong>
                                </div>
                            </div>

                        </div>

                        {{-- TABEL DETAIL --}}
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="bg-light text-center">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Dosen</th>
                                        <th>Status</th>
                                        <th>Keterangan</th>
                                        <th>Bukti</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    @foreach ($items as $p)
                                        <tr>
                                            <td>{{ $p->tanggal }}</td>
                                            <td>{{ $p->dosen->nama_dosen ?? '-' }}</td>
                                            <td>
                                                <span
                                                    class="badge
                                            @if ($p->status == 'Hadir') bg-success
                                            @elseif($p->status == 'Izin') bg-warning
                                            @elseif($p->status == 'Sakit') bg-info
                                            @else bg-danger @endif">
                                                    {{ $p->status }}
                                                </span>
                                            </td>
                                            <td>{{ $p->keterangan ?? '-' }}</td>
                                            <td>
                                                @if ($p->bukti)
                                                    <a href="{{ asset('storage/' . $p->bukti) }}" target="_blank"
                                                        class="btn btn-sm btn-outline-primary">
                                                        Lihat
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            @endforeach
        @else
            <div class="text-center text-muted py-5">
                Belum ada data presensi
            </div>
        @endif

    </div>
@endsection
