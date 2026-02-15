@extends('master')

@section('main')
    <div class="container-fluid py-4">

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <h5 class="fw-bold mb-3">Edit Dosen</h5>

                <form action="{{ route('dosen.update', $dosen->nip) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        {{-- NIP --}}
                        <div class="col-md-6">
                            <label class="form-label">NIP</label>
                            <input type="number" name="nip" class="form-control" value="{{ old('nip', $dosen->nip) }}"
                                maxlength="18" required>
                        </div>

                        {{-- Nama --}}
                        <div class="col-md-6">
                            <label class="form-label">Nama Dosen</label>
                            <input type="text" name="nama_dosen" class="form-control"
                                value="{{ old('nama_dosen', $dosen->nama_dosen) }}" required>
                        </div>

                        {{-- Alamat --}}
                        <div class="col-md-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $dosen->alamat) }}</textarea>
                        </div>

                        {{-- No Telp --}}
                        <div class="col-md-6">
                            <label class="form-label">No Telp</label>
                            <input type="number" name="no_telp" class="form-control"
                                value="{{ old('no_telp', $dosen->no_telp) }}" required>
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $dosen->user->email ?? '') }}" required>
                        </div>

                    </div>

                    <div class="mt-4">
                        <a href="{{ route('dosen.index') }}" class="btn btn-secondary rounded-pill">
                            Kembali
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
