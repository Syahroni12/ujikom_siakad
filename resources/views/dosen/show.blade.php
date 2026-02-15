@extends('master')

@section('main')
    <div class="container-fluid py-4">

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Detail Dosen</h5>
                    <a href="{{ route('dosen.index') }}" class="btn btn-secondary rounded-pill">
                        Kembali
                    </a>
                </div>

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="text-muted small">NIP</label>
                        <div class="fw-semibold fs-5">
                            {{ $dosen->nip }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted small">Nama Dosen</label>
                        <div class="fw-semibold fs-5">
                            {{ $dosen->nama_dosen }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted small">No Telp</label>
                        <div class="fw-semibold fs-5">
                            {{ $dosen->no_telp }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted small">Email</label>
                        <div class="fw-semibold fs-5">
                            {{ $dosen->user->email ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="text-muted small">Alamat</label>
                        <div class="fw-semibold fs-5">
                            {{ $dosen->alamat }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted small">Dibuat Pada</label>
                        <div>
                            {{ $dosen->created_at->format('d M Y H:i') }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted small">Terakhir Diupdate</label>
                        <div>
                            {{ $dosen->updated_at->format('d M Y H:i') }}
                        </div>
                    </div>

                </div>

                <div class="mt-4">
                    <a href="{{ route('dosen.edit', $dosen->nip) }}" class="btn btn-warning rounded-pill px-4">
                        Edit Data
                    </a>
                </div>

            </div>
        </div>

    </div>
@endsection
