@extends('master')

@section('main')
    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h4 class="fw-bold mb-1">Data Mahasiswa</h4>
                <p class="text-muted small mb-0">Daftar mahasiswa terdaftar</p>
            </div>

            <div class="text-end">

                {{-- Tombol Tambah --}}
                <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary rounded-pill px-4 mb-3">
                    + Tambah Mahasiswa
                </a>

                {{-- Form Search --}}
                <form action="{{ route('mahasiswa.index') }}" method="GET" class="d-flex gap-2 justify-content-end">

                    <input type="text" name="search" class="form-control rounded-pill" style="width: 300px;"
                        placeholder="Cari NIM, Nama, atau No HP..." value="{{ request('search') }}">

                    <button type="submit" class="btn btn-outline-primary rounded-pill px-4">
                        <i class="bi bi-search"></i>
                        cari
                    </button>

                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="bi bi-arrow-clockwise"></i>
                        refresh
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
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Semester</th>
                                <th>No HP</th>
                                <th>Golongan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @forelse($mahasiswa as $item)
                                <tr>
                                    {{-- @dump($item->nim) --}}
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nim }}</td>
                                    <td>{{ $item->Nama }}</td>
                                    <td>{{ $item->Semester }}</td>
                                    <td>{{ $item->NoHp }}</td>
                                    <td>{{ $item->golongan->nama_gol ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('mahasiswa.edit', $item->nim) }}"
                                            class="btn btn-sm btn-warning rounded-pill">
                                            Edit
                                        </a>

                                        <form action="{{ route('mahasiswa.destroy', $item->nim) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-danger rounded-pill"
                                                onclick="confirmDelete(event, '{{ route('mahasiswa.destroy', $item->nim) }}')">
                                                Hapus
                                            </button>
                                        </form>


                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-muted">
                                        Data belum tersedia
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
        function confirmDelete(event, url) {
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
