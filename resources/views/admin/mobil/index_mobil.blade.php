@extends('layouts.app')

@section('title', 'Mobil')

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
                    <i class="fas fa-car me-2"></i> Daftar Mobil
                </h3>
                <a href="{{ route('mobil.create') }}" class="btn btn-primary fw-semibold shadow-sm">
                    <i class="fa fa-plus me-1"></i> Tambah Mobil
                </a>
            </div>

            <table class="table table-hover table-bordered align-middle rounded">
                <thead class="table-primary">
                    <tr>
                        <th class="text-center" style="width:60px;">No</th>
                        <th>Merk</th>
                        <th>Nama</th>
                        <th class="text-center">Plat Nomor</th>
                        <th class="text-center" style="width:110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mobils as $index => $mobil)
                        <tr>
                            <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                            <td>{{ $mobil->merk }}</td>
                            <td>{{ $mobil->nama ?? '-' }}</td>
                            <td class="text-center">{{ $mobil->plat_nomor }}</td>
                            <td class="text-center">
                                <a href="{{ route('mobil.edit', $mobil->id_mobil) }}"
                                   class="btn btn-warning btn-sm shadow-sm me-1">
                                    <i class="fa fa-edit"></i>
                                </a>

                                <form action="{{ route('mobil.destroy', $mobil->id_mobil) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin ingin menghapus mobil ini?')"
                                            class="btn btn-danger btn-sm shadow-sm">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-3 text-muted">
                                Tidak ada data mobil.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>

@endsection

@push('styles')
<style>
    .table th, .table td {
        vertical-align: middle !important;
    }
</style>
@endpush
