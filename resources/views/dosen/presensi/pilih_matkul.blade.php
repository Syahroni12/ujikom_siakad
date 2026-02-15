@extends('master')
@section('main')
    <div class="container py-4">
        <h4 class="fw-bold mb-4">{{ $title }}</h4>

        <div class="row">
            @foreach ($matkul as $item)
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6>{{ $item->matakuliah->nama_mk }}</h6>
                            <a href="{{ route('presensi.create', $item->kode_mk) }}"
                                class="btn btn-primary btn-sm rounded-pill mt-2">
                                Input Presensi
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
