@extends('master')

@section('main')
    <div class="container py-4">

        <h4 class="fw-bold mb-4">{{ $title }}</h4>

        @php
            $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        @endphp

        {{-- Nav Tabs --}}
        <ul class="nav nav-tabs mb-3" id="jadwalTab" role="tablist">
            @foreach ($hariList as $index => $hari)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $index == 0 ? 'active' : '' }}" id="{{ $hari }}-tab"
                        data-bs-toggle="tab" data-bs-target="#{{ $hari }}" type="button" role="tab">
                        {{ $hari }}
                    </button>
                </li>
            @endforeach
        </ul>

        {{-- Tab Content --}}
        <div class="tab-content">

            @foreach ($hariList as $index => $hari)
                <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}" id="{{ $hari }}" role="tabpanel">

                    <div class="card shadow-sm border-0">
                        <div class="card-body">

                            @if (isset($jadwal[$hari]) && $jadwal[$hari]->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="bg-light text-center">
                                            <tr>
                                                <th>Jam</th>
                                                <th>Mata Kuliah</th>
                                                <th>Ruangan</th>
                                                <th>Golongan</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-center">
                                            @foreach ($jadwal[$hari] as $item)
                                                <tr>
                                                    <td>
                                                        {{ $item->jam_mulai }} -
                                                        {{ $item->jam_selesai }}
                                                    </td>
                                                    <td>{{ $item->matakuliah->nama_mk }}</td>
                                                    <td>{{ $item->ruangan->nama_ruang }}</td>
                                                    <td>{{ $item->golongan->nama_gol }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center text-muted py-4">
                                    Tidak ada jadwal hari {{ $hari }}
                                </div>
                            @endif

                        </div>
                    </div>

                </div>
            @endforeach

        </div>

    </div>
@endsection
