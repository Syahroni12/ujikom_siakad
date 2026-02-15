@extends('master')
@section('main')
    <div class="container py-4">

        <form action="{{ route('presensi.store') }}" method="POST">
            @csrf

            <input type="hidden" name="kode_mk" value="{{ $kode_mk }}">

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Hari</label>
                    {{-- <input type="text" name="hari" class="form-control" required> --}}
                    {{-- dropdown --}}
                    <select name="hari" class="form-control" required>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        {{-- <option value="Sabtu">Sabtu</option>
                        <option value="Minggu">Minggu</option> --}}
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>
            </div>

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mahasiswa as $mhs)
                        <tr>
                            <td>
                                {{ $mhs->mahasiswa->Nama }}
                                <input type="hidden" name="nim[]" value="{{ $mhs->mahasiswa->nim }}">
                            </td>
                            <td>
                                <select name="status[]" class="form-control">
                                    <option>Hadir</option>
                                    <option>Sakit</option>
                                    <option>Izin</option>
                                    <option>Alpa</option>
                                </select>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <button type="submit" class="btn btn-primary rounded-pill">
                Simpan
            </button>

        </form>
    </div>
@endsection
