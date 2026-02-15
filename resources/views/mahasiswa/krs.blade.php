@extends('master')

@section('main')
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h4 class="fw-bold">{{ $title }}</h4>
                <p class="text-muted small mb-0">
                    Total SKS:
                    <span class="fw-bold">{{ $totalSks }} SKS</span>
                </p>
            </div>

            {{-- Filter Semester --}}
            <form method="GET">
                <select name="semester" onchange="this.form.submit()" class="form-select rounded-pill">
                    <option value="">Semua Semester</option>

                    @foreach ($semesterList as $sem)
                        <option value="{{ $sem }}" {{ $semester == $sem ? 'selected' : '' }}>
                            Semester {{ $sem }}
                        </option>
                    @endforeach
                </select>
            </form>

        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light text-center">
                            <tr>
                                <th>No</th>
                                <th>Kode MK</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Semester</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @forelse($krs as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->kode_mk }}</td>
                                    <td>{{ $item->matakuliah->nama_mk }}</td>
                                    <td>{{ $item->matakuliah->sks }}</td>
                                    <td>{{ $item->matakuliah->semester }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-muted">
                                        Belum mengambil mata kuliah
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
@endsection
