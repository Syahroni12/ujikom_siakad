@extends('master')

@section('main')
    <style>
        .table-hover tbody tr:hover {
            background: #fff;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
        }

        .table-hover tbody tr {
            transition: .2s
        }
    </style>

    <div class="container-fluid py-4">

        {{-- HEADER --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Data Ruangan</h4>
                <p class="text-muted small mb-0">Daftar ruangan yang terdaftar di sistem</p>
            </div>

            <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Ruangan
            </button>
        </div>

        {{-- TABLE --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="text-center">
                                <th class="py-3">No</th>
                                <th class="py-3">Nama Ruangan</th>
                                <th class="py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ruangan as $item)
                                <tr class="text-center">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nama_ruang }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">

                                            <button type="button" class="btn btn-sm btn-warning rounded-pill"
                                                data-bs-toggle="modal" data-bs-target="#modalEdit"
                                                onclick="edit({{ $item }})">
                                                Edit
                                            </button>

                                            <button class="btn btn-sm btn-danger rounded-pill"
                                                onclick="hapus({{ $item->id_ruang }})">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">
                                        Data ruangan belum tersedia
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>

    {{-- MODAL TAMBAH --}}
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">

                <form action="{{ route('tambahruangan') }}" method="POST">
                    @csrf

                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title fw-bold">Tambah Ruangan</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Ruangan</label>
                            <input type="text" name="nama_ruang" class="form-control" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    {{-- MODAL EDIT --}}
    <div class="modal fade" id="modalEdit" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('updateruangan') }}" method="POST">
                    @csrf

                    <div class="modal-header bg-warning">
                        <h5 class="modal-title fw-bold">Edit Ruangan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Ruangan</label>
                            <input type="text" name="nama_ruang" class="form-control" id="nama_ruang" required>
                        </div>
                        <input type="hidden" name="id_ruang" id="id_ruang">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning rounded-pill">
                            Simpan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    {{-- END MODAL EDIT --}}

    <script>
        function hapus(id) {
            Swal.fire({
                title: 'Yakin hapus data?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "/deleteruangan/" + id;
                }
            })
        }

        function edit(ruangan) {
            $('#nama_ruang').val(ruangan.nama_ruang);
            $('#id_ruang').val(ruangan.id_ruang);
        }
    </script>
@endsection
