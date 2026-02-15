@extends('master')

@section('main')
    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h4 class="fw-bold mb-1">Data Dosen</h4>
                <p class="text-muted small mb-0">Daftar dosen terdaftar</p>
            </div>

            <div class="text-end">

                {{-- Tombol Tambah --}}
                <a href="{{ route('dosen.create') }}" class="btn btn-primary rounded-pill px-4 mb-3">
                    + Tambah Dosen
                </a>

                {{-- Form Search --}}
                <form action="{{ route('dosen.index') }}" method="GET" class="d-flex gap-2 justify-content-end">

                    <input type="text" name="search" class="form-control rounded-pill" style="width: 300px;"
                        placeholder="Cari NIP, Nama, atau No Telp..." value="{{ request('search') }}">

                    <button type="submit" class="btn btn-outline-primary rounded-pill px-4">
                        <i class="bi bi-search"></i>
                        Cari
                    </button>

                    <a href="{{ route('dosen.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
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
                                <th>NIP</th>
                                <th>Nama Dosen</th>
                                <th>No Telp</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @forelse($dosen as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nip }}</td>
                                    <td>{{ $item->nama_dosen }}</td>
                                    <td>{{ $item->no_telp }}</td>
                                    <td>{{ $item->alamat }}</td>
                                    <td>
                                        <a href="{{ route('dosen.edit', $item->nip) }}"
                                            class="btn btn-sm btn-warning rounded-pill">
                                            Edit
                                        </a>

                                        <a href="{{ route('dosen.show', $item->nip) }}"
                                            class="btn btn-sm btn-info rounded-pill">
                                            Detail
                                        </a>
                                        <form action="{{ route('dosen.destroy', $item->nip) }}" method="POST"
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
                                    <td colspan="6" class="py-4 text-muted">
                                        Data dosen belum tersedia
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
