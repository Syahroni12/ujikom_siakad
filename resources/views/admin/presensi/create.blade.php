@extends('master')

@section('main')
    <div class="container py-4">

        <h4 class="fw-bold mb-4">{{ $title }}</h4>

        <form action="{{ route('admin.presensi.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                {{-- PILIH JADWAL --}}
                <div class="col-md-6">
                    <label>Jadwal</label>
                    <select name="jadwal_id" id="jadwalSelect" class="form-control" required>
                        <option value="">-- Pilih Jadwal --</option>
                        @foreach ($jadwal as $j)
                            <option value="{{ $j->id }}" data-gol="{{ $j->kode_mk }}">
                                {{ $j->hari }} -
                                {{ $j->matakuliah->nama_mk }}
                                ({{ $j->dosen->nama_dosen }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" value="{{ now()->toDateString() }}" class="form-control" required>
                </div>

            </div>

            <hr>

            {{-- TABEL MAHASISWA --}}
            <div id="mahasiswaContainer"></div>

            <div class="mt-4 text-end">
                <button class="btn btn-primary rounded-pill">
                    Simpan Semua
                </button>
            </div>

        </form>

    </div>

    <script>
        const mahasiswaData = @json(\App\Models\Mahasiswa::with('golongan')->get());

        document.getElementById('jadwalSelect')
            .addEventListener('change', function() {

                const golId = this.options[this.selectedIndex]
                    .getAttribute('data-gol');

                const container =
                    document.getElementById('mahasiswaContainer');

                container.innerHTML = "";

                const filtered = mahasiswaData
                    .filter(m => m.id_gol == golId);

                if (filtered.length === 0) {
                    container.innerHTML =
                        "<p class='text-muted'>Tidak ada mahasiswa</p>";
                    return;
                }

                let html = `
    <table class="table table-bordered mt-3">
    <thead>
    <tr>
        <th>Nama</th>
        <th>Status</th>
        <th>Keterangan</th>
    </tr>
    </thead>
    <tbody>
    `;

                filtered.forEach(m => {

                    html += `
        <tr>
            <td>${m.Nama}</td>
            <td>
                <select name="mahasiswa[${m.nim}][status]"
                        class="form-control">
                    <option>Hadir</option>
                    <option>Izin</option>
                    <option>Sakit</option>
                    <option>Alpa</option>
                </select>
            </td>
            <td>
                <input type="text"
                       name="mahasiswa[${m.nim}][keterangan]"
                       class="form-control">
            </td>
        </tr>
        `;
                });

                html += "</tbody></table>";

                container.innerHTML = html;
            });
    </script>
@endsection
