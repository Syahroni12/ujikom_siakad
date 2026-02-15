@extends('master')

@section('main')
    <div class="container-fluid py-4">

        <div class="mb-4">
            <h4 class="fw-bold mb-1">Edit Jadwal Kuliah</h4>
            <p class="text-muted small mb-0">Form perubahan jadwal perkuliahan</p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        {{-- HARI --}}
                        <div class="col-md-6">
                            <label class="form-label">Hari</label>
                            <select name="hari" class="form-control" required>
                                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $h)
                                    <option value="{{ $h }}"
                                        {{ old('hari', $jadwal->hari) == $h ? 'selected' : '' }}>
                                        {{ $h }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- JAM --}}
                        <div class="col-md-3">
                            <label class="form-label">Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control"
                                value="{{ old('jam_mulai', $jadwal->jam_mulai) }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control"
                                value="{{ old('jam_selesai', $jadwal->jam_selesai) }}" required>
                        </div>

                        {{-- MATA KULIAH --}}
                        <div class="col-md-4">
                            <label class="form-label">Mata Kuliah</label>
                            <select name="kode_mk" id="kode_mk" class="form-control" required>
                                <option value="">-- Pilih Mata Kuliah --</option>
                                @foreach ($matakuliah as $mk)
                                    <option value="{{ $mk->kode_mk }}"
                                        {{ old('kode_mk', $jadwal->kode_mk) == $mk->kode_mk ? 'selected' : '' }}>
                                        {{ $mk->nama_mk }} (Semester {{ $mk->semester }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- DOSEN --}}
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
                                @foreach ($ruangan as $r)
                                    <option value="{{ $r->id_ruang }}"
                                        {{ old('id_ruang', $jadwal->id_ruang) == $r->id_ruang ? 'selected' : '' }}>
                                        {{ $r->nama_ruang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- GOLONGAN --}}
                        <div class="col-md-4">
                            <label class="form-label">Golongan</label>
                            <select name="id_gol" class="form-control" required>
                                @foreach ($golongan as $g)
                                    <option value="{{ $g->id_gol }}"
                                        {{ old('id_gol', $jadwal->id_gol) == $g->id_gol ? 'selected' : '' }}>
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
                            Update
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

    {{-- SCRIPT AUTO FILTER DOSEN --}}
    <script>
        const pengampuData = @json($pengampu);
        const selectedNip = "{{ old('nip', $jadwal->nip) }}";

        const kodeMkSelect = document.getElementById('kode_mk');
        const dosenSelect = document.getElementById('dosenSelect');

        function loadDosen(kodeMk) {

            dosenSelect.innerHTML = '<option value="">-- Pilih Dosen --</option>';

            const filtered = pengampuData.filter(p => p.kode_mk === kodeMk);

            filtered.forEach(p => {

                const selected = p.nip === selectedNip ? 'selected' : '';

                dosenSelect.innerHTML += `
                <option value="${p.nip}" ${selected}>
                    ${p.dosen.nama_dosen}
                </option>
            `;
            });
        }

        // Load pertama kali (biar edit langsung muncul dosennya)
        if (kodeMkSelect.value) {
            loadDosen(kodeMkSelect.value);
        }

        // Jika matkul diganti
        kodeMkSelect.addEventListener('change', function() {
            loadDosen(this.value);
        });
    </script>
@endsection
