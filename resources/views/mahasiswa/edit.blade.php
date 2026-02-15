@extends('master')

@section('main')
    <div class="container-fluid py-4">

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <h5 class="fw-bold mb-3">Edit Mahasiswa</h5>

                <form action="{{ route('mahasiswa.update', $mahasiswa->nim) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">NIM</label>
                            <input type="text" name="nim" class="form-control" value="{{ $mahasiswa->nim }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama</label>
                            <input type="text" name="Nama" class="form-control" value="{{ $mahasiswa->Nama }}"
                                required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="Alamat" class="form-control" rows="3" required>{{ $mahasiswa->Alamat }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">No HP</label>
                            <input type="text" name="NoHp" class="form-control" maxlength="13" required
                                value="{{ $mahasiswa->NoHp }}" oninput="this.value = this.value.replace(/[^0-9]/g,'')">
                        </div>


                        <div class="col-md-6">
                            <label class="form-label">Semester</label>
                            <input type="number" name="Semester" class="form-control" value="{{ $mahasiswa->Semester }}"
                                required>
                        </div>

                        {{-- input email --}}
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ $mahasiswa->user->email ?? '' }}" required>
                        </div>

                        {{-- dropdown golongan --}}
                        <div class="col-md-6">
                            <label class="form-label">Golongan</label>
                            <select name="id_gol" class="form-select" required>
                                <option value="">-- Pilih Golongan --</option>
                                @foreach ($golongan as $g)
                                    <option value="{{ $g->id_gol }}"
                                        {{ $mahasiswa->id_gol == $g->id_gol ? 'selected' : '' }}>
                                        {{ $g->nama_gol }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <div class="mt-4">
                        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary rounded-pill">
                            Kembali
                        </a>
                        <button type="submit" class="btn btn-warning rounded-pill px-4">
                            Update
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
@endsection
