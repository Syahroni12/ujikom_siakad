@extends('master')

@section('main')
    <div class="container-fluid py-4">

        <div class="mb-4">
            <h4 class="fw-bold mb-1">Edit Pengampu</h4>
            <p class="text-muted small mb-0">Form pengampu dosen dan mata kuliah</p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <form action="{{ route('pengampu.update', $pengampu->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        {{-- Dosen --}}
                        <div class="col-md-12">
                            <label class="form-label">Dosen</label>
                            <select name="nip" class="form-control" required>
                                <option value="">-- Pilih Dosen --</option>
                                @foreach ($dosen as $d)
                                    <option value="{{ $d->nip }}"
                                        {{ old('nip', $pengampu->nip) == $d->nip ? 'selected' : '' }}>
                                        {{ $d->nip }} - {{ $d->nama_dosen }}
                                    </option>
                                @endforeach
                            </select>
                            @error('nip')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Mata kuliah (dropdown, 1 data) --}}
                        <div class="col-md-12">
                            <label class="form-label">Mata Kuliah</label>
                            <select name="kode_mk" class="form-control" required>
                                <option value="">-- Pilih Mata Kuliah --</option>
                                @foreach ($matakuliah as $m)
                                    <option value="{{ $m->kode_mk }}"
                                        {{ old('kode_mk', $pengampu->kode_mk) == $m->kode_mk ? 'selected' : '' }}>
                                        {{ $m->kode_mk }} - {{ $m->nama_mk }}
                                    </option>
                                @endforeach
                            </select>

                            @error('kode_mk')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    <div class="mt-4 text-end">
                        <a href="{{ route('pengampu.index') }}" class="btn btn-secondary rounded-pill px-4">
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
