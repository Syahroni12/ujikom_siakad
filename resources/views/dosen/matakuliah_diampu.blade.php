@extends('master')

@section('main')
    <div class="container py-4">

        <div class="mb-4">
            <h4 class="fw-bold">{{ $title }}</h4>
            <p class="text-muted small">Daftar mata kuliah yang Anda ampu</p>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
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
                            @forelse($matakuliah as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->kode_mk }}</td>
                                    <td>{{ $item->nama_mk }}</td>
                                    <td>{{ $item->sks }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-muted">
                                        Belum ada mata kuliah yang diampu
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection
