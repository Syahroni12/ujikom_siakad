@extends('master')

@section('main')
    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h4 class="fw-bold mb-1">Data Jadwal Kuliah</h4>
                <p class="text-muted small mb-0">Daftar jadwal perkuliahan</p>
            </div>

            <div class="text-end">

                {{-- Tombol Tambah --}}
                <a href="{{ route('jadwal.create') }}" class="btn btn-primary rounded-pill px-4 mb-3">
                    + Tambah Jadwal
                </a>

                {{-- Form Search --}}
                <form action="{{ route('jadwal.index') }}" method="GET" class="d-flex gap-2 justify-content-end">

                    <input type="text" name="search" class="form-control rounded-pill" style="width: 300px;"
                        placeholder="Cari hari, mata kuliah, ruang, atau golongan..." value="{{ request('search') }}">

                    <button type="submit" class="btn btn-outline-primary rounded-pill px-4">
                        <i class="bi bi-search"></i>
                        Cari
                    </button>

                    <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="bi bi-arrow-clockwise"></i>
                        Refresh
                    </a>

                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-center">
                            <tr>
                                <th>No</th>
                                <th>Hari</th>
                                <th>Jam</th>
                                <th>Mata Kuliah</th>
                                <th>Ruang</th>
                                <th>Golongan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @forelse($jadwal as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->hari }}</td>
                                    <td>
                                        {{ $item->jam_mulai }} - {{ $item->jam_selesai }}
                                    </td>
                                    <td>
                                        {{ $item->matakuliah->nama_mk ?? '-' }}
                                    </td>
                                    <td>
                                        {{ $item->ruangan->nama_ruang ?? '-' }}
                                    </td>
                                    <td>
                                        {{ $item->golongan->nama_gol ?? '-' }}
                                    </td>
                                    <td>
                                        <a href="{{ route('jadwal.edit', $item->id) }}"
                                            class="btn btn-sm btn-warning rounded-pill">
                                            Edit
                                        </a>

                                        <a href="{{ route('jadwal.show', $item->id) }}"
                                            class="btn btn-sm btn-info rounded-pill">
                                            Detail
                                        </a>

                                        <form action="{{ route('jadwal.destroy', $item->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-danger rounded-pill"
                                                onclick="confirmDelete(event)">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-muted">
                                        Data jadwal belum tersedia
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script>
        function confirmDelete(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Yakin hapus?',
                text: 'Data ini tidak dapat dikembalikan',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    event.target.closest('form').submit();
                }
            });
        }
    </script>
@endsection
