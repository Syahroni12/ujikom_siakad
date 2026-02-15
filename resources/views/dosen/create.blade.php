@extends('master')

@section('main')
    <div class="container-fluid py-4">

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <h5 class="fw-bold mb-3">Tambah Dosen</h5>

                <form action="{{ route('dosen.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">NIP</label>
                            <input type="tel" name="nip" class="form-control" required value="{{ old('nip') }}"
                                maxlength="18">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Dosen</label>
                            <input type="text" name="nama_dosen" class="form-control" required
                                value="{{ old('nama_dosen') }}">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat') }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">No Telp</label>
                            <input type="text" name="no_telp" class="form-control" maxlength="13" required
                                value="{{ old('no_telp') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                        </div>

                    </div>

                    <div class="mt-4">
                        <a href="{{ route('dosen.index') }}" class="btn btn-secondary rounded-pill">
                            Kembali
                        </a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
@endsection
