@extends('layouts.app')

@section('title', 'Ruangan')

@section('content')

@if(session('success'))
    <div class="alert alert-success text-center fw-semibold shadow-sm">
        {{ session('success') }}
    </div>
@endif

<div class="container mt-4">

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-semibold text-primary">
                    <i class="fas fa-door-open me-2"></i> Daftar Ruangan
                </h3>
                <a href="{{ route('ruangan.create') }}" class="btn btn-primary fw-semibold shadow-sm">
                    <i class="fa fa-plus me-1"></i> Tambah Ruangan
                </a>
            </div>

            <table class="table table-hover table-bordered align-middle rounded">
                <thead class="table-primary">
                    <tr>
                        <th class="text-center" style="width:60px;">No</th>
                        <th>Nama Ruangan</th>
                        <th>Lokasi</th>
                        <th class="text-center">Kapasitas</th>
                        <th class="text-center" style="width:110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ruangans as $index => $ruangan)
                        <tr>
                            <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                            <td>{{ $ruangan->nama_ruangan }}</td>
                            <td>{{ $ruangan->lokasi ?? '-' }}</td>
                            <td class="text-center">{{ $ruangan->kapasitas ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('ruangan.edit', $ruangan->id_ruangan) }}"
                                   class="btn btn-warning btn-sm shadow-sm me-1">
                                    <i class="fa fa-edit"></i>
                                </a>

                                <form action="{{ route('ruangan.destroy', $ruangan->id_ruangan) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin ingin menghapus ruangan ini?')"
                                            class="btn btn-danger btn-sm shadow-sm">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-3 text-muted">
                                Tidak ada data ruangan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>

@endsection
