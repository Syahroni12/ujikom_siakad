@extends('master')

@section('main')
    <div class="container-fluid py-4">

        <div class="mb-4">
            <h4 class="fw-bold mb-1">Tambah Jadwal Kuliah</h4>
            <p class="text-muted small mb-0">Form penambahan jadwal perkuliahan</p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <form action="{{ route('jadwal.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">

                        {{-- HARI --}}
                        <div class="col-md-6">
                            <label class="form-label">Hari</label>
                            <select name="hari" class="form-control" required>
                                <option value="">-- Pilih Hari --</option>
                                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $h)
                                    <option value="{{ $h }}" {{ old('hari') == $h ? 'selected' : '' }}>
                                        {{ $h }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- JAM --}}
                        <div class="col-md-3">
                            <label class="form-label">Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai') }}"
                                required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control" value="{{ old('jam_selesai') }}"
                                required>
                        </div>

                        {{-- MATA KULIAH --}}
                        <div class="col-md-4">
                            <label class="form-label">Mata Kuliah</label>
                            <select name="kode_mk" id="kode_mk" class="form-control" required>
                                <option value="">-- Pilih Mata Kuliah --</option>
                                @foreach ($matakuliah as $mk)
                                    <option value="{{ $mk->kode_mk }}">
                                        {{ $mk->nama_mk }} (Semester {{ $mk->semester }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- DOSEN OTOMATIS --}}
                        <div class="col-md-4">
                            <label class="form-label">Dosen Pengampu</label>
                            <select name="nip" id="dosenSelect" class="form-control" required>
                                <option value="">-- Pilih Dosen --</option>
                            </select>
                        </div>

                        {{-- RUANG --}}
                        <div class="col-md-4">
                            <label class="form-label">Ruang</label>
                            <select name="id_ruang" class="form-control" required>
                                <option value="">-- Pilih Ruang --</option>
                                @foreach ($ruangan as $r)
                                    <option value="{{ $r->id_ruang }}">
                                        {{ $r->nama_ruang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- GOLONGAN --}}
                        <div class="col-md-4">
                            <label class="form-label">Golongan</label>
                            <select name="id_gol" class="form-control" required>
                                <option value="">-- Pilih Golongan --</option>
                                @foreach ($golongan as $g)
                                    <option value="{{ $g->id_gol }}">
                                        {{ $g->nama_gol }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <div class="mt-4 text-end">
                        <a href="{{ route('jadwal.index') }}" class="btn btn-secondary rounded-pill px-4">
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

    {{-- SCRIPT AUTO FILTER DOSEN --}}
    <script>
        const pengampuData = @json($pengampu);

        document.getElementById('kode_mk')
            .addEventListener('change', function() {

                const kodeMk = this.value;
                const dosenSelect = document.getElementById('dosenSelect');

                dosenSelect.innerHTML = '<option value="">-- Pilih Dosen --</option>';

                const filtered = pengampuData.filter(p => p.kode_mk === kodeMk);

                filtered.forEach(p => {
                    dosenSelect.innerHTML += `
                <option value="${p.nip}">
                    ${p.dosen.nama_dosen}
                </option>
            `;
                });
            });
    </script>
@endsection
