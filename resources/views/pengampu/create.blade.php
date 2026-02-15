@extends('master')

@section('main')
    <div class="container-fluid py-4">

        <div class="mb-4">
            <h4 class="fw-bold mb-1">Tambah Pengampu</h4>
            <p class="text-muted small mb-0">Form pengampu dosen dan mata kuliah</p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <form action="{{ route('pengampu.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">

                        {{-- Dosen (full atas) --}}
                        <div class="col-md-12">
                            <label class="form-label">Dosen</label>
                            <select name="nip" class="form-control" required>
                                <option value="">-- Pilih Dosen --</option>
                                @foreach ($dosen as $d)
                                    <option value="{{ $d->nip }}" {{ old('nip') == $d->nip ? 'selected' : '' }}>
                                        {{ $d->nip }} - {{ $d->nama_dosen }}
                                    </option>
                                @endforeach
                            </select>
                            @error('nip')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Mata Kuliah (di bawah, 2 kolom checklist) --}}
                        <div class="col-md-12">
                            <label class="form-label">Mata Kuliah</label>

                            <div class="border rounded p-2" style="max-height:220px; overflow-y:auto">

                                <div class="row">
                                    @foreach ($matakuliah as $m)
                                        <div class="col-md-6">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="kode_mk[]"
                                                    value="{{ $m->kode_mk }}" id="mk{{ $m->kode_mk }}"
                                                    {{ is_array(old('kode_mk')) && in_array($m->kode_mk, old('kode_mk')) ? 'checked' : '' }}>

                                                <label class="form-check-label" for="mk{{ $m->kode_mk }}">
                                                    {{ $m->kode_mk }} - {{ $m->nama_mk }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            </div>

                            @error('kode_mk')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                            @error('kode_mk.*')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>


                    <div class="mt-4 text-end">
                        <a href="{{ route('pengampu.index') }}" class="btn btn-secondary rounded-pill px-4">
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
