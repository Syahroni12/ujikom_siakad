@extends('master')

@section('main')
    <div class="container py-4">

        <h4 class="fw-bold mb-4">{{ $title }}</h4>

        <form action="{{ route('admin.presensi.update', $presensi->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label>Mahasiswa</label>
                    <input type="text" class="form-control" value="{{ $presensi->mahasiswa->Nama }}" disabled>
                    {{-- hidden input untuk nim --}}
                    <input type="hidden" name="nim" value="{{ $presensi->nim }}">
                </div>

                <div class="col-md-6">
                    <label>Mata Kuliah</label>
                    <input type="text" class="form-control" value="{{ $presensi->matakuliah->nama_mk }}" disabled>
                    {{-- hidden input untuk kode_mk --}}
                    <input type="hidden" name="kode_mk" value="{{ $presensi->kode_mk }}">
                    {{-- input:nip --}}
                    <input type="hidden" name="nip" value="{{ $presensi->nip }}">
                </div>

                <div class="col-md-4">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $presensi->tanggal }}" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option {{ $presensi->status == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                        <option {{ $presensi->status == 'Izin' ? 'selected' : '' }}>Izin</option>
                        <option {{ $presensi->status == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                        <option {{ $presensi->status == 'Alpa' ? 'selected' : '' }}>Alpa</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label>Keterangan</label>
                    <input type="text" name="keterangan" value="{{ $presensi->keterangan }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Upload Bukti</label>
                    <input type="file" name="bukti" class="form-control">

                    @if ($presensi->bukti)
                        <div class="mt-2">
                            <a href="{{ asset('storage/' . $presensi->bukti) }}" target="_blank"
                                class="btn btn-info btn-sm">
                                Lihat Dokumen
                            </a>
                        </div>
                    @endif
                </div>

            </div>

            <div class="mt-4 text-end">
                <button class="btn btn-primary rounded-pill">
                    Update
                </button>
            </div>

        </form>

    </div>
@endsection
